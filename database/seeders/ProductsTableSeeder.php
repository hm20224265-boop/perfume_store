<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Perfume;

class PerfumeSeeder extends Seeder
{
    public function run()
    {
        $perfumes = [

            
            [
                "name" => "DIOR HOMME",
                "description" => "Dior Homme is a refined and modern fragrance that embodies elegance and understated masculinity. It opens with fresh and vibrant notes that blend seamlessly into a warm, woody heart, creating a smooth and sophisticated scent. With its balanced composition and long-lasting presence, Dior Homme is perfect for the confident man who appreciates timeless style and subtle luxury.",
                "price" => 109.00,
                "category_id" => 2,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/jsFDeNY0ICQNxSl2RN3S3oBrCUdoHFwkMVaq3dqF.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/rvtcfhOebnnvkTPgEIYEUROLEvmgCDmsWRbPlYcL.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/Of7y89J99dNNXvfe9gofFIsIiLVzpXaSraraIDDy.jpg"
                ]
            ],

            [
                "name" => "9 PM Essence",
                "description" => "9 PM Essence is a sophisticated and captivating fragrance designed for the evening. It opens with rich, vibrant top notes that transition into a warm and sensual heart.",
                "price" => 119.00,
                "category_id" => 3,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/paRSfFRnbvkqMTGpSmpdMUH137ySkIdOPCdxgvSk.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/IwX1KMnbo9nAukPLst1ErJXPjCTuCiYbY9CZWESe.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/a3qXJW6FW2KkJoinxoViK1f1T86RGm7h64SmXHUK.jpg"
                ]
            ],

            [
                "name" => "Miss Aura",
                "description" => "Miss Aura is a delicate and enchanting fragrance that exudes elegance and femininity.",
                "price" => 109.00,
                "category_id" => 4,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/G5gMrQVSPD7FpKVg4CLV8lP6SOtR0J8xQiG1Dg1E.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/4AaPahUmMjUpyZjTX7EP1jP0iYfuYzfQLpQWG4h4.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/Em9xDNvDDLCRYzBI0UUe8eBT0AlicAyXgdKKgPxB.jpg"
                ]
            ],

            [
                "name" => "AQUATIC CITRUS",
                "description" => "Fresh and invigorating fragrance combining zesty citrus with clean watery heart.",
                "price" => 99.00,
                "category_id" => 5,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/8tD9QKQVWxHDJEmyso9J4X1EnfD5gF5a9E3zQ5W9.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/CnUMeSVmKeY07bjG4ZIs5gPEr8bbKM5ZY59au4KG.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/E4nPAh7cHnr6UBat5QFi8ow49oVqUVSCVYKpr8by.jpg"
                ]
            ],

            [
                "name" => "LEATHER PASSIONWOOD",
                "description" => "Bold fragrance combining rich leather with warm woody undertones.",
                "price" => 109.00,
                "category_id" => 6,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/iSLpkYyEOTzGtUyMu8pQ64k9H0NIOUKtIETMVuFd.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/CyFkQRO4A1VaSLnA4CUTn7wJiNV0AZRnlfxX6UQF.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/QzcvkLMby6ugPvQ2RA2wtOx7Oay6h7KQfsNBlrAJ.jpg"
                ]
            ],

            [
                "name" => "SPICY AMBER LEATHER",
                "description" => "Warm and captivating fragrance blending amber and leather with subtle spice.",
                "price" => 119.00,
                "category_id" => 7,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/vTZ2jMHwzC12X98eSzyeWpzt2MCDi57e6bhoCo3Q.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/76rT1bPUfJE7LNHICabfVO81YsWJANkkPlDM9i8P.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/FpaqwNrnUGQMxOi2IWPxeCQX5fOarfJfgxyaCdom.jpg"
                ]
            ],

            [
                "name" => "SWEET APPLE Mint",
                "description" => "Fresh playful fragrance combining crisp apple with refreshing mint.",
                "price" => 109.00,
                "category_id" => 8,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/WfMD8Eh74sO5Z31w6E2STLE0J9WkSDNbBckXbnDB.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/asm9sTNW0FfOaUDn2UI4XN2mqiJQzBTxfanI2s9Q.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/wuJgX6n12grm21kHFBxjb8tZY53qcmluvh7KUph7.jpg"
                ]
            ],

            [
                "name" => "Vanilla Bourbon Coka",
                "description" => "Warm indulgent fragrance blending sweet vanilla with rich bourbon.",
                "price" => 99.00,
                "category_id" => 9,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/MUjT1Edrz8p2jL6ySeX7LbYakTwZRc6I4booySgC.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/zc5tDQ23uh0mb0iHOKILiaGxRHnIO3NGpx6EQlIc.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/Eh0pPfXdeyBeRlO6QoRbgfvt2Ra1v5QzCzw2fk6M.jpg"
                ]
            ],

            [
                "name" => "Pineapple Birchwood",
                "description" => "Fresh vibrant fragrance combining juicy pineapple with warm birch.",
                "price" => 109.00,
                "category_id" => 10,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/hPAhGoFlAYS8TIdGFSbxXU4K2ErPfIxGAuqOrK6U.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/eBF0TM44LMtdRfrUROcQZhoKHEM117BvhudL4X8X.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/92WWVRFkPLjZwN8RH0dL0iSfRD1K1wU769xfqTTW.jpg"
                ]
            ],

            [
                "name" => "Seductive Honey",
                "description" => "Warm luxurious fragrance blending sweet honey with amber undertones.",
                "price" => 109.00,
                "category_id" => 15,
                "gender" => "Unisex",
                "images" => [
                    "http://127.0.0.1:8000/storage/perfumes/sZI3dj6dbTktvoMkWKPMT6qXzDoj9zBMZnJJWmaZ.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/59YJh6GvpCmSpMeMK6yhWvQELQhKfyr8qFiCEquf.jpg",
                    "http://127.0.0.1:8000/storage/perfumes/Vfttbj2l6TboQJlhyJUZEI8dX1ITzF5M3GfDFD3O.jpg"
                ]
            ],
        ];

        foreach ($perfumes as $perfume) {
            Perfume::create($perfume);
        }
    }
}