<?php

namespace App\Http\Controllers;

use App\Models\Affiliation;
use App\Models\Contact;
use App\Models\User;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class AffiliationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Affiliation::with(['contact', 'user', 'promotion'])->latest();

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->search) {
            $s = '%' . $request->search . '%';
            $query->whereHas('contact', function ($q) use ($s) {
                $q->where('first_name', 'like', $s)
                  ->orWhere('last_name', 'like', $s)
                  ->orWhere('phone', 'like', $s)
                  ->orWhere('dni', 'like', $s);
            })->orWhere('immunotec_id', 'like', $s);
        }

        if ($request->type) {
            $query->where('affiliation_type', $request->type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $affiliations = $query->paginate(20)->withQueryString();

        $stats = [
            'total'      => Affiliation::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))->count(),
            'activas'    => Affiliation::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))->where('status', 'activa')->count(),
            'clientes'   => Affiliation::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))->where('affiliation_type', 'cliente')->where('status', 'activa')->count(),
            'consultores'=> Affiliation::when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))->where('affiliation_type', 'consultor')->where('status', 'activa')->count(),
        ];

        return view('affiliations.index', compact('affiliations', 'stats'));
    }

    public function create(Request $request)
    {
        $contact = $request->contact_id ? Contact::find($request->contact_id) : null;
        $contacts = Contact::where('active', true)->orderBy('first_name')->get();
        $promotions = $this->getAffiliationPromotions();
        $consultants = $this->getConsultants();

        return view('affiliations.form', compact('contact', 'contacts', 'promotions', 'consultants'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAffiliation($request);
        $validated['user_id'] = $this->resolveUserId($request);

        // Prevenir duplicado de afiliación activa
        $existing = Affiliation::where('contact_id', $validated['contact_id'])
            ->where('status', 'activa')
            ->first();

        if ($existing) {
            return back()
                ->withErrors(['contact_id' => 'Este contacto ya tiene una afiliación activa. Edítala o cámbiala de estado antes de crear una nueva.'])
                ->withInput();
        }

        $affiliation = Affiliation::create($validated);
        $this->syncContactFlags($affiliation);
        NotificationService::affiliationCreated($affiliation);

        return redirect()->route('affiliations.show', $affiliation)
            ->with('success', 'Afiliación registrada exitosamente.');
    }

    public function show(Affiliation $affiliation)
    {
        $affiliation->load(['contact.contactStatus', 'user', 'promotion.items.product']);
        return view('affiliations.show', compact('affiliation'));
    }

    public function edit(Affiliation $affiliation)
    {
        $affiliation->load(['contact', 'promotion']);
        $contacts = Contact::where('active', true)->orderBy('first_name')->get();
        $promotions = $this->getAffiliationPromotions();
        $consultants = $this->getConsultants();

        return view('affiliations.form', compact('affiliation', 'contacts', 'promotions', 'consultants'));
    }

    public function update(Request $request, Affiliation $affiliation)
    {
        $validated = $this->validateAffiliation($request);

        $affiliation->update($validated);
        $this->syncContactFlags($affiliation->fresh());

        return redirect()->route('affiliations.show', $affiliation)
            ->with('success', 'Afiliación actualizada exitosamente.');
    }

    public function destroy(Affiliation $affiliation)
    {
        $contact = $affiliation->contact;
        $affiliation->delete();

        // Resetear flags si no quedan afiliaciones activas
        if ($contact) {
            $hasActive = Affiliation::where('contact_id', $contact->id)
                ->where('status', 'activa')->exists();
            if (!$hasActive) {
                $contact->update([
                    'is_client_affiliate'     => false,
                    'is_consultant_affiliate' => false,
                ]);
            }
        }

        return redirect()->route('affiliations.index')
            ->with('success', 'Afiliación eliminada.');
    }

    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    private function validateAffiliation(Request $request): array
    {
        return $request->validate([
            'contact_id'       => 'required|exists:contacts,id',
            'affiliation_type' => 'required|in:cliente,consultor',
            'affiliation_date' => 'required|date',
            'promotion_id'     => 'nullable|exists:promotions,id',
            'vp'               => 'nullable|numeric|min:0',
            'vc'               => 'nullable|numeric|min:0',
            'status'           => 'required|in:activa,inactiva,cancelada',
            'observations'     => 'nullable|string|max:2000',
            'immunotec_id'     => 'nullable|string|max:100',
        ]);
    }

    private function resolveUserId(Request $request): int
    {
        $user = Auth::user();
        if ($user->isAdmin() && $request->user_id) {
            return (int) $request->user_id;
        }
        return $user->id;
    }

    private function syncContactFlags(Affiliation $affiliation): void
    {
        $contact = $affiliation->contact;
        if (!$contact) return;

        $isActive = $affiliation->status === 'activa';

        $contact->update([
            'is_client_affiliate'     => $isActive && $affiliation->affiliation_type === 'cliente',
            'is_consultant_affiliate' => $isActive && $affiliation->affiliation_type === 'consultor',
        ]);
    }

    private function getAffiliationPromotions()
    {
        return Promotion::where('active', true)
            ->whereIn('type', ['paquete_afiliacion', 'otro'])
            ->orderBy('name')
            ->get();
    }

    private function getConsultants()
    {
        return Auth::user()->isAdmin()
            ? User::role('consultor')->where('active', true)->orderBy('name')->get()
            : collect();
    }
}
