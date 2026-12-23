@extends('front/layouts/master') 
@section('content')
<main id="content" class="wrapper layout-page">
    <section class="z-index-2 position-relative pb-2 mb-12">
        <div class="bg-body-secondary mb-3">
            <div class="container">
                <nav class="py-4 lh-30px" aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center py-1 mb-0">
                        <li class="breadcrumb-item">
                            <a title="Home" href="../index.html">Accueil</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a title="Shop" href="shop-layout-v2.html">Boutique</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Souhaits</li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <section class="container container-xxl mb-13 mb-lg-15">
        <div class="text-center">
            <h2 class="mb-13">Ma liste de souhait</h2>
        </div>
        @php
            $wishlistItems = Cart::session('wishlist')->getContent();
        @endphp
        @if($wishlistItems->isEmpty())
            <div class="text-center">
                <p>Votre liste de souhait a été vidé.</p>
            </div>
        @else
            <div class="table-responsive-md">
                <table class="table" style="min-width: 710px">
                    <tbody>
                    @foreach($wishlistItems as $item)
                        <tr class="border">
                            <th scope="row" class="ps-xl-10 py-6 d-flex align-items-center border-0">     
                                    <form action="{{ route('wishlist.remove', $item->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-link text-muted p-0" aria-label="Retirer {{ $item->name }}">Retirer</button>
                </form>
                                <div class="d-flex align-items-center">
                                    <div class="ms-6 me-7">
                                        @php 
                                        // Récupération des images ou image par défaut
                                        $images = $item->attributes['images'] ?? []; 
                                        $imageSrc = !empty($images) && isset($images[0]) ? asset('storage/' . $images[0]) : asset('default-image.png'); 
                                        @endphp
                                        <img src="{{ $imageSrc }}" data-src="{{ $imageSrc }}" class="lazy-image" width="75" height="100" alt="{{ $item->name }}">
                                    </div>
                                    <div>
                                        <p class="text-body-emphasis fw-semibold mb-5">{{ $item->name }}</p>
                                        <p class="fw-bold fs-14px mb-4 text-body-emphasis">
                                            <span>${{ number_format($item->price * (1 - ($item->attributes->discount / 100 ?? 0)), 2) }}</span>
                                        </p>
                                    </div>
                                </div>
                            </th>
                            <td class="align-middle text-end pe-10">
                                <form method="post" action="{{ route('cart_add', ['id' => $item->id]) }}" class="mb-9 pb-2">
                                    @csrf
                                    <span class="me-6">En stock</span>
                                    <input type="hidden" name="quantity" value="1" />
                                    <button type="submit" class="btn fs-15px px-9 lh-sm btn-outline-dark">Ajouter au Panier</button>
                                </form>
                            </td>                            
                        </tr>
                    @endforeach
                        
                        <tr>
                            <td class="border-0 py-8 px-0">
                                <a href="{{ route('produit') }}" class="btn px-9 btn-outline-dark">Continuer vos achats</a>
                            </td>
                            <td class="border-0 text-end py-8 px-0">
                                <form method="post" action="{{ route('viderWishlist') }}">
                                    @csrf
                                    <button class="btn btn-dark btn-hover-bg-primary btn-hover-border-primary text-light">Vider la liste</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        @endif
    </section>
</main>
@endsection
