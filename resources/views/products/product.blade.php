<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    @include('partials.navbar')

    <!-- Product Section -->
    <div class="max-w-6xl mx-auto p-6 grid md:grid-cols-2 gap-8">

        @if(session('success'))
            <div class="md:col-span-2 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Product Image -->
        <div>
            <img src="{{ $product->image_url }}" class="rounded shadow" alt="{{ $product->name }}">
        </div>

        <!-- Product Details -->
        <div>
            <h2 class="text-2xl font-bold mb-2">{{ $product->name }}</h2>
            <p class="text-gray-600 mb-4">{{ $product->description ?? 'No description available.' }}</p>

            <p class="text-xl font-semibold text-green-600 mb-4">${{ number_format($product->price, 2) }}</p>

            <!-- Add to Cart Form -->
            <form method="POST" action="{{ route('cart.add') }}" class="mb-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Quantity -->
                <div class="mb-4">
                    <label class="block mb-1">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border p-2 w-20">
                </div>

                <!-- Buttons -->
                <div class="space-x-4">
                    <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Add to Cart</button>
                    <button type="button" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">Buy Now</button>
                </div>
            </form>
        </div>

    </div>

    <!-- Related Products -->
    <div class="max-w-6xl mx-auto p-6">
        <h3 class="text-xl font-semibold mb-4">Related Products</h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <a href="">
                <div class="bg-white p-4 rounded shadow">
                    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBwgHBgkIBwgKCgkLDRYPDQwMDRsUFRAWIB0iIiAdHx8kKDQsJCYxJx8fLT0tMTU3Ojo6Iys/RD84QzQ5OjcBCgoKDQwNGg8PGjclHyU3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3Nzc3N//AABEIAJQAlAMBIgACEQEDEQH/xAAcAAACAgMBAQAAAAAAAAAAAAAFBgMEAAECBwj/xAA8EAACAQMDAgQDBgQEBgMAAAABAgMABBEFEiExQQYTUWEUIjJxgZGhsdEjQlLBM2Lh8AcVFkOS8SQ0cv/EABkBAAIDAQAAAAAAAAAAAAAAAAECAAMEBf/EACQRAAICAgIBBQEBAQAAAAAAAAABAhEDIRIxQQQiMlFhE4Fx/9oADAMBAAIRAxEAPwBPEEiyxwuAd/UelQ3Noiy+VGSr7uuasLcpHeh3yduetalaN7gys21eorEWnccOxRHJ8x9cdauRQpvDMMgDvUEVuzt5wLMh71aiAHI5HpQdMVELWyvNlT83fFWktFjyB9RqSC3yxkBwccVzD57XOSRgdaWwkkUT7DLjpxWbzkHb+FdC7jUtGc5J6VHJkIWyEi7s3QffUV2EvRpG0OWQZPQ1Xa3mclF4UcnFaeGf4eKRZAYzyrKchh7HvUyXciELGAwI59aKsNEfkMfkxkdqH3MDK+FjxRuKRRIN3De/eo2kWW6wyYHr60UEER2fmocEgjrXMltJNHs2HaOpo9JErMTC4UYxist4Zk+nYynuetLasVpCv5E0Ug8tiVH8pqeC+lhDo/UGmCSBnbDRDJPBFV9Q0yCVCQpVu5AqNpgoEXOt+SBtbDUPXxVJFKd8Qce1FrjRdPe3QsczHgE5oPe+E54wWilByehFGChLYXBkr+KoXO42zD7xWUN/6Yvf60rKs44wbL19AZJwsYx6+1VprZgAOuaZRZRyRPMyHcTzUD2EioCke5Rz70ikSypYzt5K25kK8cir0ClpQsHzL3OK3HZKzhXXy3I61E9tfQZWxbcM4/elsX/gVMLWwHmPlT0PoaijeNXIIJJ6YrUt18LBEsw354YH1ru3ID7iNqnpQaslMr/CssoYrxnJzVTxPcEWQtE4Q/O2Py/v+FMcRhmfZIcLjlqR/EE+SfnLAkkE+nQflUb8I0Ylez07/hjqQi8J2VpcIssQDhBIAeNx9aZ7rwroWoxiS2iWzm7eT9P/AI9PwpQ8H2fw/h2y8zI/hgjPvyaYo7ww42sePep/anTLpYVLaFfxH4cvNLfdMmYjwkqH5T+xoCRco/zY24wD616o2uWlxA1teqjRvwQ3I/0+2ky+tILae5aLM1vbsmGHJKtux9424P4013uJRKEo9gXTEmhmaS6JaNhwCOlUr+4vBIVtN3DdAOgo+bm3lG0/SelVwtvFKzNuVDxx3peyt/gJtLzU4Z4xMwCN0Z+lEItXuy7hrdHUHG5eQalYQF3jlwDjjvxUsD26QmKFV3AVP8AmBtc1R/JURxBG/ShNnqWqzu3lhXC+oxTNd2An+eRQVYc+1Vm09YYk8kciipJKicmDl1a7UYktju71lHVaNlG+MFselZU5DWC0dthI3EdgDUcd7cRrtQHnqD2ruxuH3Ku3GDj5uhom0aAD5RvJpZe3sregUt/L5inZu2HLUQhufMj3Jhc81u40zzx5kJ2g8ECpdM06F/ME8xQJ2Peh2GgVeOsqMZGy+e3ao4rkBxDcltw+njrU13GwlkESF1Vvk9Gqxo2lXN/KXntvLhT65XOdo9qe6VsZJt0jIS8tvNK52QKMEmliaF9Y1yC1UYRnG/2Qdfypj1+4lkdLO1hdIchYo15Zj9go34U8PDRraS81Aj4mXqvXC/0j+5/aqVPfJm6OPhHiGyRDaw24wPKXnFQXE6RxcvyegqrNf8mX3oVqLkS71bKPyMdvas7dmhKi1cXKjLOQFxkmgNp4jMN8GiBCeYZW5+okFVz92Tj3od4l1UCCO2TuMv8AZ6ff+9LkVxtYeuck+9dL0eOo8mYfWZLfBHrE1vYahFHPC/lmTOUHG0+3sapLppspHALzI/YnOKqeGb1YLVrO8iZHkAdWI6jGKtpLIbl4UYlAeGP6Us1FT0UKPtN/8riyZbYGNs5JkOc1BNp198UkihV29QvSi8MrjKuoOK09+xYR7CM8AiluyJWV4I7nb5bDIPU1JOBAmSozWnuJ4ZAAcn2qrfRSXhV2OMdjVfb2RxRFLdRRvjYx4zxW6iAGOY249qypTBTBkmJJw0O907MF4orbXETqdxUEL83rn2pZhv76ylubTzl25wrFf0o1YQ6dJAouriQS7xhlGdp/anlFgki8bm1uDt099sw69amSXEROoRgY/nxUJsYbWd7uJgMtsJB6kd8VLr+ox2dnGbhmML4CbFBZ29AKi+kWcqINWv7TR5IkxHLcZBeA7shCM9QDzyOKLW2vprKQWcMPwNufq2EAk+vevOtUvRc6tLc3BIeRkUkDOAFAyfwojp7vFKoZsEdCOlU5E6NmNR8HokMGl6YGljTdMRy5O5m9s+nsKG3t89wdwb7qFeezYOc8VtSfXmqJMviq2ammLJgAk9MY60Ivb+a2gbzcALnANFLiQQZbqxGQPSkDxBffE3ZiySqdSecmrcGL+kqEzZOEbKk93JcTtLJ9TduwFdW8ggdXYBiDlQ3SobaIzzBI8Fj+lWW06+kIaKzuZEH8yRMw/IV1JSSXFHNhBzlyZ6hYanb3llBePCDE3ytgf4b9x/f8asLesXcQRBQ3Abb2pN8EaibG/NleFkjnwrJKuOe3B7+h9fvpou9TltpSjxxg9OO47GsL+i3JCgzZ+WTz096nZEJBVVxn8aG215M8KtD5bHB4HWhl7qV6MgMCEPTbj7qWMvorikH5Yowp2qFJ4oNcJKmJHZgEPQd6kj1VprASIyxPHw6nk0PvNWuIh5TiMo3O+i4puySSCAnZwGRCQe4Wt1SXUY7ZRGELDqCvStUeD+yUBrpZJLl5JQkjFtuQuNtEdPDxz4g8po3YCMkfMCOpPtVm7Vb2XzXBiw38gDFvXNXEQfDn4eIMyN80YO1sVZbfZCPUo4n1JbSSZQ4AO0D5c0Jv9Oe9vLoLOqR2kZjUk5UOQCxGfQYH3mrK70kkvUjlhV25VxyuPeh+nE3GhyvIjMkrSO4KZ35Yt079qH6gtClDHumDyTOX3cAtjP8AvFHdMkZn8tjnywNv/wCT+xyPsxS9YCATDZCxcscnbjbyaMRv8NcRTdQH2sOxU/7zS5VviacelY3RKNue1Y8gB2p9ZwAK1HIhQBeg61HCfPmLKNypkKPfvWKtmtA3xBdG2hcL8zBefc0hsrNIJixDM/GO4/3mm3xefIgxnnknFLlyvlSW0PURsUYj2xn9fyroemVY+X2YvUu8ij9DjpEMMFn5jssYC5ZiAOO9O3heEzXED3UiyW86nCSHLIcZH2cA0kaeWuCoZd0cYCgY+pjyT93FE4INZht2na+TYuW/hRAE8Hp1rPTcts0Na0OWpjT5rxo7byCkH+JuGWz14Y9PsobrsdvPbRyxbSUO8Fzwyn1+/wDWk/SbrV9Smu7SKaBnkbczKpwRxyT+Xanq5tZDp0azrGknkgOIwdoIHQe1DJcHbYqXKLQqxSz/ABu4ZjjVT8yc59qr390yowWRiBy+/jJ7VctVjtUZluCIi4+ZfpWrS3+m3T3MUyRzSN13DrgelXLiYdCb8T5k+1pftAPBFXY5FlhRZt20twfXFEbnTdGNwkUcRhkmHyOh4P8ArXcPh+2tYWQTSqxztLcgUZAcWyjcNFNKXjk2L0wDWVXiaC0Xyb+0kkmU/VF0I7VlNxYtMaZGYW5dsFlHBByCPwzVeGcYWSKTzVf6QgzUcsjMfkOC3AqSPdFLjCHb1VugHpQm2noZ96IdRSeSOZbado5JUKmAtnk9Psq1BpVpZW23z9nyALvbGOKp6jqlzb3MdvFFDFIVLs4O4sgwPlPbkiqt1psOp6MrzXbTymRmMm4k49MVIwbBFvyKLCTTrqSC5VXG9mBjIbAJ9e9XS1vdxhY5sHH0twaoyRol55SkmOP5QT1xRa2slmUgqMds96TI4qVmzHbiFNKlkWzZ3BZw3lYz/N0z69MGjtnGIQVwMheT60vaPZJb6qsLKwBTzUG843Dr9vHr6UxSkxqxxg4xxWfNS6NWK/Il+JH+I1KNMbhvHHrzk/otCLz4gX8j3iYmaRmCt3Jxj86t61KfipHjbDR/SR6k/stDLZ5by9VpXaR2fe5bk8dK6EY8MaX4c5vnlb/R48Nx+XbrnJAUjpnPrx61luNALbbS0mkuCflBt3Kg++e1d2d1bWMCyXk6Qp25yT91TnWjqTpp2kQFDNnM0i4OO5A69M/jWLHdtm6aVUDtJOnme6j1Q3SyEhx8J5hCckdug6V6JpbW02kRG1kkliAIVpdxY+uS3PXNJ99p11o89pfaXEZBCnlvGf8AuIev54NH9K8Q2GpRfDROba5x/wDXmGwg+3qKmb3dAxxrsHDQLYSSbJJog3JVTlftxXN1pEfnxXLndJGCvmxjkg+oozcSG2tlRmkWVkPYFSM9PUev31SW9AK8YyuB6VdF3FMyTilJgiPSrZrmISTSyIrAqB255olrEVoqRojSIAOpzxXEjkgnZsUHJNQzXscEXmFiwXgg8g596OyukBXs74tmLy5EP0sp7VlX5NR01mykD4/ykgVlN7g0VDcn5F2kENuIYY6dK7l1eO4gEE1tL5+cxzAYBHTkf76UPvJ1urlB8UiPKOm0kKAfXp7VTvbXfJFLFqNpN5XQeZjHFGuQiab32WdbjJvIwZEdRCwB65UMB+1S2mpxRwhoGA2x/OXYEEehBpObULhg8GY225QMBngkdPw/OjdvHGmhxRgKLjfknHOw8/qKacOMbCvcyCJfiLmWXaGWRs4UdKNWOYiEY5Xtmh1pbhTz8p7GjVu+1AsoWVR/UvP49axTlbN+ONE+o7oPhb6EbngbJUfzL0P5Vl9qsfwhmil+Vlyjf3rczwmE+XIVP9EnP59/wFJt3dqLhoQv/wARjuIB5U56/f6VZigsklfgGXJ/OLryQai38IM3y7iWx+Q/KudFeTe6woDI5ADHoBg5/tVHUTKZmMhyCSBjpRDwyyqZZG+lQK25dQbMOH5oZ1trWxMbSRtd6hMP4asc49z7U0+F7FLOfzZ2Elw/LP2+we1AdAt3mL30w/iyn5f8q9hTXYRqJQGdAT6mudKTujpJasMymMPtIGDUMnh7T9Tj23UAZs8MvDKfUGrKWXmurPMmAPeiMSWyfIlzHv8ATP70HFpiuaFDVNMu9PtfLuJzd28Z/gs3+IAecFu/saD2k5WQpP5axuCA8pG1T0xz354p58Q2xOnTF/nUDfkdTjn+1It4YpYyskBML8Zb17VbhlaaZnzLaoL2YYW6xbmV1bchbnt+lUb+wd9PuEjIdxGTtA9PSp7O5T4LayAzIBtPsKhuNSitXSaVwwZsHHQH/WnKRPtdYsIYyt1bSyOTncpwMVlUdTsbi51G4mtrYCNnJ25+k+lZVicfsr5BGDS4nUs6sUjJLxmQDJ7/ANqGa1BDaxBLSJigbc0nB68hftANMsi6XmO4Yyh2Xd87HpxgkE1xt0vUnZskhjjKHaC3fGR7jpRtxdk14E2C1gaVC11Gj7wHi/nXnt60xiFA5EQIVmJAPXrXUmiq07fC20G+N90YVvmkGDnJPcdue59K1YvvcFj81JnnekafTxXbCUNuEVSORjvUh2hSfxqFpBGCu7I70F1XWFhVooid54G3rms0ISm6RqnOMFbI9f1Lafhocl24zQxEhitvMuHBD8kAd/7L7/bVeF9t2vmsGdlOWyfloiktuyxC6RA7rjP1Kw6V0FBY1xRzZzeSVgWdzdQNKVAeI4IXptP7H9auaGC8MqNkJIypn9f7Vd1XSodOtZmtpPPFz5aQ8cg8lhj24/GqFtcLBLHAuMRn5sdyetPN8oOiQ1JWeg6ZNuGM4GAAD6U5aFbrM67WKnA5AxSJpFyrKp96c9HvWgnjljPyAgEZrkRaUtnWabjaPRrGwIiBaUsMdaiv7GNVYvhsjv2q/plylzbKwI+6uNSxs+2ug4LjaOYpy50IurL8NGyRHEbA5WvJ9c1OUSmNTlYmKqC2B9teteJmCW7nHPA5rxHUkEmq3WBlRKy8/bWfDHci/wBQ/iTR63LAziEnawAA/b0q/ptteasWFumVVvNK7sAew/OhHww+oBtoHOB0pz0G3t7aBQYd6soDncQft9jVkq8GZWyv/wBK6zkiPVkhUHATy2NbrpnurSSSKO6mdNxKlxyAe1aocpFfFgeRLq6vnTe1xb/SEdd2CSe44/EjIoQdNmQ28cyzRqXxtP8AL7mmR5tahuj5kNtLFKcEIpRTn/N/7qDV3kghY2tvGJMHdsXLe5+71q5OtEa2darAthJHPbXCbogv0uCOnHT86oX+o2nnma2Qw7uXUvkbu+Pao/D+qXs99KJrIXUMvDqqhdmPTPb2q3/yBjdyjTzubcVMlwQFgHfHZjzjJ6UjxrlUmW48la8gi61SWRCEJUEYBPGT6UFEm5wzHljjdjO37qek8Dxz7Eub9UCjARBjOT15OfvxzRRP+HcEMYZPNk4+oEdPsxVkZ44aQsuU3s8uCt5jbAz9sjP40SsLGS8ha1dsKr71cHd5f9QP28ffint/C0UYKhWbsVeXbjjitxeGIkieFo44EYBpHjk+rHIHHJA6/b24pnnj4B/PYl6rdNDEipnemY406+TwuSf83T7KCQFkkV8Z2nPP516u/hGznjUvcB2Y5wh6Z696Vtd8LtZyN5IZlHO41IZI1RJRZT03UPhioLYQ8qfamW31hlICv82OB6ikNTsPltxg8H0Pv7Vct7t4ZRuAGCOc5GKpyenV8ka8PqNcWfQfgnWVNkgZwc8Zph1G6YxErgjrXgum+ITEUMEgXDcZOKbb3xiY7KLc8bORgndVi6oEoe6y74j1BJ3jgB5eRQR9/wD7rzCWNXuWliZXWWZycdjn/WmOC8bU9WWSM7/Li34HTe3Cj86KWHh1kQJCI9w67iDznmqlDjF/ouWSlJfgvWthqMJUw2olQdVUg5ovFuLJ8Vay2zlSBuXacU1R6Z5MRR1kKKM46fpXUsMctu0U2HjAOC7flnsaRsEVSFCSSSMhfLL8dcVlS6rIum3QhYSTqyB45IjwVPTPHWspiWgHHJJLbXStK4+GdPLZTg4bPB9qqzTSzTtucjAHIA9D7VqsqMo8Fm0V4rjzDNI5K+UFbGAoHbA/Oi9rZJIFkMkud+CA3Bz1yKysqT+QEWtIkNjqd7HEFYsFBdx82COldXetX8V8YknISInbj7v3NZWVSvmNH5FDStc1Ca6ulnn81csxDjOTg1bP8EwGPgTOhZTyOeuM9Kysp5dlzLulTfG7hOifTnIXHeiMVvFMpDIF6/TW6ygOLPizRbAuYjAv0bt4ADZ+0V51aELcC3dVkjL7cP2+ysrK24ujNk7GIeHbV/8Av3KgjOAy/wBxWofDNm8yK89ywz03L+1brKtpC2w74Zt4bPXls7aMRxRQtPkElmcEAZJ68E16NAVksmmZF8xX6ge9ZWVnzDwNWUhkQYATcCSFyB3qN0TC25UNGcNz1FZWVm8Fgv3awtIFe3jbYNi5z0BOO9arKyltin//2Q=="
                        class="mb-2 w-full h-64 object-cover">
                    <h4 class="font-semibold">Product 1</h4>
                    <p class="text-green-600">$50</p>
                </div>
            </a>

            <div class="bg-white p-4 rounded shadow">
                <img src="https://via.placeholder.com/200" class="mb-2">
                <h4 class="font-semibold">Product 2</h4>
                <p class="text-green-600">$70</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <img src="https://via.placeholder.com/200" class="mb-2">
                <h4 class="font-semibold">Product 3</h4>
                <p class="text-green-600">$90</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <img src="https://via.placeholder.com/200" class="mb-2">
                <h4 class="font-semibold">Product 4</h4>
                <p class="text-green-600">$110</p>
            </div>

        </div>
    </div>

</body>

</html>
