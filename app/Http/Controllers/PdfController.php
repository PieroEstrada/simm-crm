<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Contact;
use App\Models\ContactProtocol;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PdfController extends Controller
{
    /**
     * Comprobante de venta
     */
    public function sale(Sale $sale)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $sale->user_id !== $user->id) {
            abort(403);
        }

        $sale->load(['contact', 'user', 'items.product.category']);

        $appName = \App\Models\Setting::get('app.name', 'SIMM');
        $currency = \App\Models\Setting::get('currency.symbol', 'S/');

        $pdf = Pdf::loadView('pdf.sale', compact('sale', 'appName', 'currency'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("venta-{$sale->sale_number}.pdf");
    }

    /**
     * Protocolo asignado a un contacto
     */
    public function contactProtocol(ContactProtocol $contactProtocol)
    {
        $user = Auth::user();
        $contactProtocol->load([
            'contact',
            'protocol.phases.items.product',
            'protocol.baseProtocol',
            'assignedBy',
        ]);

        if (!$user->isAdmin() && $contactProtocol->contact->assigned_user_id !== $user->id) {
            abort(403);
        }

        $appName = \App\Models\Setting::get('app.name', 'SIMM');

        $pdf = Pdf::loadView('pdf.protocol', compact('contactProtocol', 'appName'))
            ->setPaper('a4', 'portrait');

        $contactName = str_replace(' ', '_', $contactProtocol->contact->full_name ?? 'contacto');
        return $pdf->stream("protocolo-{$contactName}.pdf");
    }

    /**
     * Ficha del contacto
     */
    public function contact(Contact $contact)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $contact->assigned_user_id !== $user->id) {
            abort(403);
        }

        $contact->load([
            'contactType', 'contactStatus', 'interestLevel', 'assignedUser',
            'healthConditions.healthCondition',
            'affiliation.promotion',
            'protocols.protocol',
            'sales',
        ]);

        $appName = \App\Models\Setting::get('app.name', 'SIMM');
        $currency = \App\Models\Setting::get('currency.symbol', 'S/');

        $pdf = Pdf::loadView('pdf.contact', compact('contact', 'appName', 'currency'))
            ->setPaper('a4', 'portrait');

        $name = str_replace(' ', '_', $contact->full_name);
        return $pdf->stream("ficha-{$name}.pdf");
    }
}
