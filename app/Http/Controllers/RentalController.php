<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Film;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function create()
    {
        $films = Film::orderBy('title')->get();

        $customers = DB::table('customer')
                        ->select('customer_id', 'first_name', 'last_name')
                        ->get();

        return view('rentals.create', compact('films', 'customers'));
    }

    // Procesar la renta
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customer,customer_id',
            'film_id'     => 'required|exists:film,film_id',
        ]);

        $yaRentada = DB::table('rental as r')
            ->join('inventory as i', 'i.inventory_id', '=', 'r.inventory_id')
            ->where('i.film_id', $data['film_id'])
            ->where('r.customer_id', $data['customer_id'])
            ->whereNull('r.return_date')
            ->exists();

        if ($yaRentada) {
            return back()->withInput()->with('error', 'Ya tienes rentada esta película y no la has devuelto.');
        }

        $inventory = DB::table('inventory as i')
            ->where('i.film_id', $data['film_id'])
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                    ->from('rental as r')
                    ->whereColumn('r.inventory_id', 'i.inventory_id')
                    ->whereNull('r.return_date');
            })
            ->first();

        if (!$inventory) {
            return back()->withInput()->with('error', 'No hay copias disponibles de esta película.');
        }

        Rental::create([
            'rental_date'   => now(),
            'inventory_id'  => $inventory->inventory_id,
            'customer_id'   => $data['customer_id'],
            'return_date'   => null,
            'staff_id'      => 1, // staff fijo (ejemplo)
            'last_update'   => now(),
        ]);

        return redirect()->route('rentals.create')
                        ->with('success', 'Película rentada exitosamente.');
    }
}

