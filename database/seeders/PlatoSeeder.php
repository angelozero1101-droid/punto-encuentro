<?php

namespace Database\Seeders;

use App\Models\Plato;
use Illuminate\Database\Seeder;

class PlatoSeeder extends Seeder
{
    private const CUSTOM_IMAGES = [
        'Arroz con leche' => 'images/platos/arroz-con-leche.avif',
        'Ceviche clásico' => 'images/platos/ceviche-clasico.avif',
        'Cheesecake de maracuyá' => 'images/platos/cheesecake-de-maracuya.avif',
        'Jugo de maracuyá' => 'images/platos/jugo-de-maracuya.avif',
        'Chicha morada' => 'images/platos/chicha-morada.jpg',
        'Emoliente' => 'images/platos/emoliente.jpg',
        'Inca Kola' => 'images/platos/inca-kola.jpg',
        'Jugo de fresa' => 'images/platos/jugo-de-fresa.png',
        'Limonada con hierbabuena' => 'images/platos/limonada-con-hierbabuena.jpg',
        'Limonada frozen' => 'images/platos/limonada-frozen.webp',
        'Causa limeña' => 'images/platos/causa-limena.jpg',
        'Anticuchos de corazón' => 'images/platos/anticuchos-de-corazon.png',
        'Chicharrón de pescado' => 'images/platos/chicharron-de-pescado.jpg',
        'Choclo con queso' => 'images/platos/choclo-con-queso.webp',
        'Papa a la huancaína' => 'images/platos/papa-a-la-huancaina.jpg',
        'Papa rellena' => 'images/platos/papa-rellena.png',
        'Tequeños de queso' => 'images/platos/tequenos-de-queso.webp',
        'Ají de gallina' => 'images/platos/aji-de-gallina.png',
        'Arroz con pollo' => 'images/platos/arroz-con-pollo.jpg',
        'Bistec a lo pobre' => 'images/platos/bistec-a-lo-pobre.png',
        'Lomo saltado' => 'images/platos/lomo-saltado.png',
        'Milanesa de pollo' => 'images/platos/milanesa-de-pollo.png',
        'Pescado a lo macho' => 'images/platos/pescado-a-lo-macho.jpg',
        'Seco de res con frejoles' => 'images/platos/seco-de-res-con-frejoles.jpg',
        'Tallarines saltados de pollo' => 'images/platos/tallarines-saltados-de-pollo.png',
        'Tallarines verdes con bistec' => 'images/platos/tallarines-verdes-con-bistec.png',
        'Arroz con leche' => 'images/platos/arroz-con-leche.png',
        'Cheesecake de maracuyá' => 'images/platos/cheesecake-de-maracuya.png',
        'Flan casero' => 'images/platos/flan-casero.png',
        'Mazamorra morada' => 'images/platos/mazamorra-morada.png',
        'Picarones' => 'images/platos/picarones.jpg',
        'Suspiro a la limeña' => 'images/platos/suspiro-a-la-limena.png',
    ];

    private const TEMPORARY_ILLUSTRATIONS = [
    ];

    public function run(): void
    {
        $platos = [
            [
                'nombre' => 'Lomo saltado',
                'descripcion' => 'Clásico peruano con tira de res, cebolla, tomate y papas fritas.',
                'precio' => 18.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Arroz con pollo',
                'descripcion' => 'Aromático arroz con pollo, verduras y salsa especial.',
                'precio' => 15.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Ceviche clásico',
                'descripcion' => 'Pescado fresco marinando con limón, cebolla y ají.',
                'precio' => 22.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1559847844-5315695dadae?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Causa limeña',
                'descripcion' => 'Papa amarilla rellena con pollo y ají amarillo.',
                'precio' => 12.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Inca Kola',
                'descripcion' => 'Refrescante bebida peruana de sabor dulce y cítrico.',
                'precio' => 5.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Chicha morada',
                'descripcion' => 'Bebida tradicional con maíz morado y frutas.',
                'precio' => 6.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Limonada frozen',
                'descripcion' => 'Limonada congelada con un toque de menta.',
                'precio' => 8.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1497534446932-c925b458314e?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Flan casero',
                'descripcion' => 'Postre tradicional con dulce de leche y caramelo.',
                'precio' => 8.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Torta de chocolate',
                'descripcion' => 'Torta húmeda de chocolate con cobertura suave.',
                'precio' => 10.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Ají de gallina',
                'descripcion' => 'Pollo deshilachado en una cremosa salsa de ají amarillo, servido con arroz y papa.',
                'precio' => 17.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Tallarines verdes con bistec',
                'descripcion' => 'Tallarines con salsa de albahaca y espinaca, acompañados de bistec a la plancha.',
                'precio' => 19.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Pollo a la plancha',
                'descripcion' => 'Pechuga marinada y dorada a la plancha con ensalada fresca y papas.',
                'precio' => 16.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Papa a la huancaína',
                'descripcion' => 'Papas sancochadas cubiertas con salsa casera de queso y ají amarillo.',
                'precio' => 11.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Anticuchos de corazón',
                'descripcion' => 'Brochetas marinadas a la parrilla, servidas con papa dorada y salsa de ají.',
                'precio' => 16.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Jugo de maracuyá',
                'descripcion' => 'Jugo natural de maracuyá, preparado al momento.',
                'precio' => 7.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1534353473418-4cfa6c56fd38?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Suspiro a la limeña',
                'descripcion' => 'Postre tradicional de manjar blanco y merengue aromatizado con canela.',
                'precio' => 9.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Arroz con leche',
                'descripcion' => 'Postre casero de arroz cremoso con leche, canela y clavo de olor.',
                'precio' => 7.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Papa rellena',
                'descripcion' => 'Papa dorada rellena de carne sazonada, huevo y aceituna; acompaña con salsa criolla.',
                'precio' => 13.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Tequeños de queso',
                'descripcion' => 'Seis tequeños crujientes rellenos de queso, servidos con guacamole de la casa.',
                'precio' => 12.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1541529086526-db283c563270?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Chicharrón de pescado',
                'descripcion' => 'Pescado crocante en trozos con yuca dorada, sarza criolla y salsa de la casa.',
                'precio' => 19.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Choclo con queso',
                'descripcion' => 'Choclo tierno acompañado de queso fresco y una salsa suave de ají.',
                'precio' => 9.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Ensalada de la casa',
                'descripcion' => 'Lechuga, tomate, palta y vegetales frescos con vinagreta ligera.',
                'precio' => 11.00,
                'categoria' => 'Entradas',
                'imagen' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Seco de res con frejoles',
                'descripcion' => 'Res cocida lentamente con culantro, acompañada de frejoles y arroz blanco.',
                'precio' => 21.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Arroz chaufa de pollo',
                'descripcion' => 'Arroz salteado al wok con pollo, huevo, cebolla china y sillao.',
                'precio' => 17.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Tallarines saltados de pollo',
                'descripcion' => 'Fideos salteados al wok con pollo, tomate, cebolla y un toque de sillao.',
                'precio' => 18.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Bistec a lo pobre',
                'descripcion' => 'Bistec a la plancha con huevo, plátano frito, papas doradas y arroz.',
                'precio' => 24.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Milanesa de pollo',
                'descripcion' => 'Filete de pollo empanizado y dorado, con arroz y ensalada fresca.',
                'precio' => 18.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Pescado a lo macho',
                'descripcion' => 'Filete de pescado con salsa cremosa de mariscos, arroz y yuca.',
                'precio' => 27.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Pollo broaster',
                'descripcion' => 'Pollo crujiente preparado al momento con papas doradas y ensalada.',
                'precio' => 19.00,
                'categoria' => 'Fondos',
                'imagen' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Limonada con hierbabuena',
                'descripcion' => 'Limonada recién preparada con hierbabuena y hielo.',
                'precio' => 7.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1513558161293-cdaf765edfd7?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Jugo de fresa',
                'descripcion' => 'Fresas licuadas al momento, disponible con agua o leche.',
                'precio' => 8.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1546173159-315724a31696?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Emoliente',
                'descripcion' => 'Bebida tradicional de hierbas, cebada y limón, servida fría o caliente.',
                'precio' => 5.00,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Agua mineral',
                'descripcion' => 'Agua mineral personal, con o sin gas.',
                'precio' => 3.50,
                'categoria' => 'Bebidas',
                'imagen' => 'https://images.unsplash.com/photo-1523362628745-0c100150b504?auto=format&fit=crop&w=900&q=80',
                'disponible' => false,
            ],
            [
                'nombre' => 'Mazamorra morada',
                'descripcion' => 'Postre casero de maíz morado con frutas, canela y clavo de olor.',
                'precio' => 7.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Picarones',
                'descripcion' => 'Tres picarones de zapallo y camote con miel de chancaca.',
                'precio' => 10.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
            [
                'nombre' => 'Cheesecake de maracuyá',
                'descripcion' => 'Porción cremosa de cheesecake con una cobertura fresca de maracuyá.',
                'precio' => 12.00,
                'categoria' => 'Postres',
                'imagen' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=900&q=80',
                'disponible' => true,
            ],
        ];

        foreach ($platos as $plato) {
            $imagen = in_array($plato['nombre'], self::TEMPORARY_ILLUSTRATIONS, true)
                ? ''
                : (self::CUSTOM_IMAGES[$plato['nombre']] ?? null);
            if ($imagen !== null) {
                $plato['imagen'] = $imagen;
            }

            $registro = Plato::firstOrCreate(['nombre' => $plato['nombre']], $plato);
            $actualizaciones = [];
            if ($imagen !== null && $registro->imagen !== $imagen) {
                $actualizaciones['imagen'] = $imagen;
            }
            if (! $plato['disponible'] && $registro->disponible) {
                $actualizaciones['disponible'] = false;
            }
            if ($actualizaciones !== []) {
                $registro->update($actualizaciones);
            }
        }
    }
}
