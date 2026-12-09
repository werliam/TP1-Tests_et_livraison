<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use App\Models\Coupon;

class PanierController extends Controller
{
    public function index()
    {
        return view('Panier');
    }

    protected function trouverProduit($id)
    {
        return Produit::findOrFail($id);
    }

    public function ajouter(Request $request, $id)
    {
        $request->validate([
            'quantite' => 'required|integer|min:1|max:10',
        ]);

        $produit = $this->trouverProduit($id);

        $panier = session()->get('panier', []);
        $quantiteDemandee = $request->input('quantite');

        if (isset($panier[$id])) {
            $panier[$id]['quantite'] += $quantiteDemandee;
        } else {
            $panier[$id] = [
                "nom" => $produit->nom,
                "quantite" => $quantiteDemandee,
                "prix" => $produit->prix,
            ];
        }

        session()->put('panier', $panier);

        session()->flash('success', $produit->nom . ' a été ajouté au panier!');

        return redirect()->back();
    }

    public function supprimer($id)
    {
        $panier = session()->get('panier', []);

        if (isset($panier[$id])) {
            unset($panier[$id]);
            session()->put('panier', $panier);
        }

        session()->flash('success', 'Produit supprimé du panier.');
        return redirect()->route('panier');
    }

    public function appliquerCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);
        $coupon = Coupon::where('code', $request->input('code'))
            ->where('date_expiration', '>=', today()->toDateString())
            ->first();

        if (!$coupon) {
            return redirect()->route('panier')->with('error', 'Code promo invalide ou expiré.');
        }
        session()->put('coupon', $coupon->id);
        return redirect()->route('panier')->with('success', 'code promo applique');
    }



}
