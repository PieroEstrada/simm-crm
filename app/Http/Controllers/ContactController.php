<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactType;
use App\Models\ContactStatus;
use App\Models\InterestLevel;
use App\Models\HealthCondition;
use App\Models\HealthConditionCategory;
use App\Models\ContactHealthCondition;
use App\Models\User;
use App\Services\SmartTextParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContactController extends Controller
{
    protected SmartTextParser $parser;

    public function __construct(SmartTextParser $parser)
    {
        $this->parser = $parser;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Contact::query()
            ->forUser($user)
            ->with(['contactType', 'contactStatus', 'interestLevel', 'assignedUser'])
            ->where('active', true);

        // Filtros
        if ($request->search) {
            $s = '%' . $request->search . '%';
            $query->where(function($q) use ($s) {
                $q->where('first_name', 'like', $s)
                  ->orWhere('last_name', 'like', $s)
                  ->orWhere('phone', 'like', $s)
                  ->orWhere('dni', 'like', $s)
                  ->orWhere('email', 'like', $s);
            });
        }
        if ($request->status_id) {
            $query->where('contact_status_id', $request->status_id);
        }
        if ($request->type_id) {
            $query->where('contact_type_id', $request->type_id);
        }
        if ($request->interest_id) {
            $query->where('interest_level_id', $request->interest_id);
        }
        if ($request->followup_filter === 'today') {
            $query->withFollowupToday();
        } elseif ($request->followup_filter === 'overdue') {
            $query->withOverdueFollowup();
        }
        if ($request->has('assigned_user_id') && $user->isAdmin()) {
            $query->where('assigned_user_id', $request->assigned_user_id);
        }

        $contacts = $query->orderByDesc('updated_at')->paginate(20)->withQueryString();

        $statuses = ContactStatus::where('active', true)->orderBy('sort_order')->get();
        $types = ContactType::where('active', true)->orderBy('sort_order')->get();
        $levels = InterestLevel::orderBy('sort_order')->get();
        $consultants = $user->isAdmin() ? User::role('consultor')->where('active', true)->get() : collect();

        return view('contacts.index', compact('contacts', 'statuses', 'types', 'levels', 'consultants'));
    }

    public function create()
    {
        return $this->getFormView();
    }

    public function store(Request $request)
    {
        $validated = $this->validateContact($request);
        $validated['assigned_user_id'] = $this->resolveConsultantId($request);

        DB::beginTransaction();
        try {
            $contact = Contact::create($validated);
            $this->syncHealthConditions($contact, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('contacts.show', $contact)
            ->with('success', "Contacto {$contact->full_name} registrado exitosamente.");
    }

    public function show(Contact $contact)
    {
        $this->authorizeContact($contact);
        $contact->load([
            'contactType', 'contactStatus', 'interestLevel', 'assignedUser',
            'healthConditions.healthCondition.category',
            'followups.user', 'notes.user',
            'sales.items.product', 'protocols.protocol.phases.items.product',
            'affiliation.promotion', 'depletionAlerts.product',
        ]);
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        $this->authorizeContact($contact);
        return $this->getFormView($contact);
    }

    public function update(Request $request, Contact $contact)
    {
        $this->authorizeContact($contact);
        $validated = $this->validateContact($request, $contact->id);

        DB::beginTransaction();
        try {
            $contact->update($validated);
            $this->syncHealthConditions($contact, $request);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('contacts.show', $contact)
            ->with('success', 'Contacto actualizado exitosamente.');
    }

    public function destroy(Contact $contact)
    {
        $this->authorizeContact($contact);
        $contact->delete();
        return redirect()->route('contacts.index')
            ->with('success', 'Contacto eliminado.');
    }

    /**
     * Muestra el formulario de registro inteligente desde texto
     */
    public function smartImport()
    {
        return view('contacts.smart-import');
    }

    /**
     * Procesa el texto y extrae datos (AJAX)
     */
    public function parseText(Request $request)
    {
        $request->validate(['text' => 'required|string|min:10|max:2000']);
        $parsed = $this->parser->parse($request->text);
        return response()->json($parsed);
    }

    /**
     * Guarda el contacto proveniente del registro inteligente
     */
    public function storeFromParsed(Request $request)
    {
        return $this->store($request);
    }

    // -------------------------------------------------------
    // HELPERS PRIVADOS
    // -------------------------------------------------------

    private function getFormView(?Contact $contact = null)
    {
        $user = Auth::user();
        $statuses = ContactStatus::where('active', true)->orderBy('sort_order')->get();
        $types = ContactType::where('active', true)->orderBy('sort_order')->get();
        $levels = InterestLevel::orderBy('sort_order')->get();
        $consultants = $user->isAdmin() ? User::role('consultor')->where('active', true)->get() : collect();
        $healthCategories = HealthConditionCategory::with('conditions')->where('active', true)->orderBy('sort_order')->get();

        return view('contacts.form', compact('contact', 'statuses', 'types', 'levels', 'consultants', 'healthCategories'));
    }

    private function validateContact(Request $request, ?int $exceptId = null): array
    {
        return $request->validate([
            'first_name'            => 'required|string|max:100',
            'last_name'             => 'nullable|string|max:100',
            'dni'                   => 'nullable|string|max:20',
            'phone'                 => 'nullable|string|max:20',
            'email'                 => 'nullable|email|max:150',
            'age'                   => 'nullable|integer|min:1|max:120',
            'gender'                => 'nullable|in:M,F,otro',
            'country'               => 'nullable|string|max:100',
            'city'                  => 'nullable|string|max:100',
            'district'              => 'nullable|string|max:100',
            'address'               => 'nullable|string|max:255',
            'contact_type_id'       => 'nullable|exists:contact_types,id',
            'contact_status_id'     => 'nullable|exists:contact_statuses,id',
            'interest_level_id'     => 'nullable|exists:interest_levels,id',
            'has_bought_before'     => 'boolean',
            'has_used_products_before' => 'boolean',
            'is_client_affiliate'   => 'boolean',
            'is_consultant_affiliate' => 'boolean',
            'first_contact_date'    => 'nullable|date',
            'last_contact_date'     => 'nullable|date',
            'next_followup_date'    => 'nullable|date',
            'conversation_summary'  => 'nullable|string|max:5000',
            'source_message'        => 'nullable|string|max:5000',
            'observations'          => 'nullable|string|max:5000',
            'internal_notes'        => 'nullable|string|max:5000',
            'assigned_user_id'      => 'nullable|exists:users,id',
        ]);
    }

    private function resolveConsultantId(Request $request): int
    {
        $user = Auth::user();
        if ($user->isAdmin() && $request->assigned_user_id) {
            return $request->assigned_user_id;
        }
        return $user->id;
    }

    private function syncHealthConditions(Contact $contact, Request $request): void
    {
        // Eliminar condiciones anteriores
        $contact->healthConditions()->delete();

        $conditions = $request->input('health_conditions', []);
        $customConditions = $request->input('custom_conditions', []);

        foreach ($conditions as $conditionId) {
            ContactHealthCondition::create([
                'contact_id' => $contact->id,
                'health_condition_id' => $conditionId,
                'is_primary' => false,
            ]);
        }

        foreach ($customConditions as $custom) {
            if (trim($custom)) {
                ContactHealthCondition::create([
                    'contact_id' => $contact->id,
                    'health_condition_id' => null,
                    'custom_condition' => trim($custom),
                    'is_primary' => false,
                ]);
            }
        }
    }

    private function authorizeContact(Contact $contact): void
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $contact->assigned_user_id !== $user->id) {
            abort(403, 'No tienes acceso a este contacto.');
        }
    }
}
