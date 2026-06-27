<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'bashar',
            'email' => 'bashar@gmail.com',
            'password' => Hash::make('123456'),
            'phone' => '093454699',
            'pocket'=> '0',
            'state'=> 'allowed'
        ]);


        DB::table('managers')->insert([
            [
                'name' => 'bashar',
                'email' => 'bashar@gmail.com',
                'password' => Hash::make('123456789'),
                'phone' => '093454699',
            ],
        ]);





        DB::table('types')->insert([
            [
                'id'=>1,
                'name'=>'birthday',
            ],
            [
                'id'=>2,
                'name'=>'wedding',
            ],
            [
                'id'=>3,
                'name'=>'graduation',
            ],
        ]);

        DB::table('planners')->insert([
            [
                'id'=>1,
                'id_type'=>'1',
                'name'=>'sham makhoul',
                'email'=>'sham@gmail.com',
                'password' => Hash::make('123456789'),
                'phone'=>'0993564878',
            ],

            [
                'id'=>3,
                'id_type'=>'2',
                'name'=>'karen elias',
                'email'=>'karen@gmail.com',
                'password' => Hash::make('987654321'),
                'phone'=>'0993216548',
            ],

            [
                'id'=>6,
                'id_type'=>'3',
                'name'=>'bashar shatohi',
                'email'=>'bashar@gmail.com',
                'password' => Hash::make('258974631'),
                'phone'=>'0994512222',
            ],

        ]);


        DB::table('type_equipment')->insert([
            [
                'id'=>1,
                'name'=>'shows & photographing',
            ],
            [
                'id'=>2,
                'name'=>'lighting & sounds',
            ],
            [
                'id'=>3,
                'name'=>'decoration',
            ],
        ]);

        DB::table('equipment')->insert([
            [
                'id'=>11,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Singer',
                'price'=>'150000',
            ],
            [
                'id'=>12,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Show Band',
                'price'=>'100000',
            ],
            [
                'id'=>13,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Clown',
                'price'=>'75000',
            ],
            [
                'id'=>21,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Photographer',
                'price'=>'500000',
            ],
            [
                'id'=>22,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Photo Stand',
                'price'=>'50000',
            ],
            [
                'id'=>23,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'1',
                'name'=>'Rainbow Stand',
                'price'=>'50000',
            ],
            [
                'id'=>31,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'1',
                'name'=>'Colored Lighting',
                'price'=>'75000',
            ],
            [
                'id'=>32,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'1',
                'name'=>'Silver Lighting',
                'price'=>'85000',
            ],
            [
                'id'=>33,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'1',
                'name'=>'String Of Lights',
                'price'=>'65000',
            ],
            [
                'id'=>41,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'1',
                'name'=>'Speakers',
                'price'=>'95000',
            ],
            [
                'id'=>42,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'1',
                'name'=>'DJ',
                'price'=>'150000',
            ],
            [
                'id'=>81,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Red Ribbon',
                'price'=>'5000',
            ],
            [
                'id'=>82,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Purple Ribbon',
                'price'=>'6000',
            ],
            [
                'id'=>83,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Yellow Ribbon',
                'price'=>'5000',
            ],
            [
                'id'=>91,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Table Decoration',
                'price'=>'25000',
            ],
            [
                'id'=>92,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Table Napkin',
                'price'=>'25000',
            ],
            [
                'id'=>101,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Balloon Wall Decoration',
                'price'=>'45000',
            ],
            [
                'id'=>102,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'1',
                'name'=>'Wall Decoration',
                'price'=>'45000',
            ],
            [
                'id'=>111,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Wedding Chair Decoration',
                'price'=>'50000',
            ],
            [
                'id'=>112,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'White Ribbon',
                'price'=>'6000',
            ],
            [
                'id'=>113,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Golden Ribbon',
                'price'=>'7000',
            ],
            [
                'id'=>121,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Table Decoration',
                'price'=>'25000',
            ],
            [
                'id'=>122,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Flowers Decoration',
                'price'=>'35000',
            ],
            [
                'id'=>123,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Colored Decoration',
                'price'=>'30000',
            ],
            [
                'id'=>131,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Birds Decoration',
                'price'=>'45000',
            ],
            [
                'id'=>132,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Golden Wall String',
                'price'=>'20000',
            ],
            [
                'id'=>133,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'2',
                'name'=>'Wall Decoration',
                'price'=>'35000',
            ],
            [
                'id'=>141,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'2',
                'name'=>'Singer',
                'price'=>'300000',
            ],
            [
                'id'=>142,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'2',
                'name'=>'Show Band',
                'price'=>'300000',
            ],
            [
                'id'=>151,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'2',
                'name'=>'Photographer',
                'price'=>'800000',
            ],
            [
                'id'=>152,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'2',
                'name'=>'Stairs Photo Stand',
                'price'=>'80000',
            ],
            [
                'id'=>153,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'2',
                'name'=>'Photo Stand',
                'price'=>'50000',
            ],
            [
                'id'=>161,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'2',
                'name'=>'Silver String Lights',
                'price'=>'80000',
            ],
            [
                'id'=>162,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'2',
                'name'=>'Yellow String Lights',
                'price'=>'85000',
            ],
            [
                'id'=>163,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'2',
                'name'=>'Colored String Lights',
                'price'=>'90000',
            ],
            [
                'id'=>171,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'2',
                'name'=>'Speakers',
                'price'=>'95000',
            ],
            [
                'id'=>172,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'2',
                'name'=>'DJ',
                'price'=>'150000',
            ],
            [
                'id'=>211,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Wedding Chair Decoration',
                'price'=>'50000',
            ],
            [
                'id'=>212,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'White Ribbon',
                'price'=>'6000',
            ],
            [
                'id'=>213,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Golden Ribbon',
                'price'=>'7000',
            ],
            [
                'id'=>221,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Table Decoration',
                'price'=>'25000',
            ],
            [
                'id'=>222,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Flowers Decoration',
                'price'=>'35000',
            ],
            [
                'id'=>223,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Colored Decoration',
                'price'=>'30000',
            ],
            [
                'id'=>231,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Birds Decoration',
                'price'=>'45000',
            ],
            [
                'id'=>232,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Golden Wall String',
                'price'=>'20000',
            ],
            [
                'id'=>233,
                'id_type_equipment'=>'3',
                'id_type_party_equipment'=>'3',
                'name'=>'Wall Decoration',
                'price'=>'35000',
            ],
            [
                'id'=>241,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'3',
                'name'=>'Singer',
                'price'=>'300000',
            ],
            [
                'id'=>242,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'3',
                'name'=>'Show Band',
                'price'=>'300000',
            ],
            [
                'id'=>251,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'3',
                'name'=>'Photographer',
                'price'=>'800000',
            ],
            [
                'id'=>252,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'3',
                'name'=>'Stairs Photo Stand',
                'price'=>'80000',
            ],
            [
                'id'=>253,
                'id_type_equipment'=>'1',
                'id_type_party_equipment'=>'3',
                'name'=>'Photo Stand',
                'price'=>'50000',
            ],
            [
                'id'=>261,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'3',
                'name'=>'Silver String Lights',
                'price'=>'80000',
            ],
            [
                'id'=>262,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'3',
                'name'=>'Yellow String Lights',
                'price'=>'85000',
            ],
            [
                'id'=>263,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'3',
                'name'=>'Colored String Lights',
                'price'=>'90000',
            ],
            [
                'id'=>271,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'3',
                'name'=>'Speakers',
                'price'=>'95000',
            ],
            [
                'id'=>272,
                'id_type_equipment'=>'2',
                'id_type_party_equipment'=>'3',
                'name'=>'DJ',
                'price'=>'150000',
            ],
        ]);

        DB::table('type_foods')->insert([
            [
                'id'=>1,
                'name'=>'food & drinks',
            ]
        ]);

        DB::table('food')->insert([
            [
                'id'=>51,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Chocolate Cake',
                'price'=>'65000',
            ],
            [
                'id'=>52,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Vanilla Cake',
                'price'=>'65000',
            ],
            [
                'id'=>53,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Red Velvet Cake',
                'price'=>'65000',
            ],
            [
                'id'=>61,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Orange Juice',
                'price'=>'5000',
            ],
            [
                'id'=>62,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Lemon Juice',
                'price'=>'5000',
            ],
            [
                'id'=>63,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Mango Juice',
                'price'=>'6000',
            ],
            [
                'id'=>64,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Apple Juice',
                'price'=>'5000',
            ],
            [
                'id'=>65,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Coffee',
                'price'=>'9000',
            ],
            [
                'id'=>66,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Dark Tea',
                'price'=>'4000',
            ],
            [
                'id'=>67,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Nescafé',
                'price'=>'9000',
            ],
            [
                'id'=>71,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Tiramisu',
                'price'=>'15000',
            ],
            [
                'id'=>72,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'CupCakes',
                'price'=>'10000',
            ],
            [
                'id'=>73,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Cookies',
                'price'=>'10000',
            ],
            [
                'id'=>74,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Cream Puffs',
                'price'=>'25000',
            ],
            [
                'id'=>75,
                'id_type_food'=>'1',
                'id_type_party_food'=>'1',
                'name'=>'Cheesecake',
                'price'=>'25000',
            ],


            //put the name of cake
            [
                'id'=>181,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cake1',
                'price'=>'65000',
            ],
            [
                'id'=>182,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cake2',
                'price'=>'65000',
            ],
            [
                'id'=>183,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cake3',
                'price'=>'65000',
            ],
            [
                'id'=>191,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Orange Juice',
                'price'=>'5000',
            ],
            [
                'id'=>192,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Lemon Juice',
                'price'=>'5000',
            ],
            [
                'id'=>193,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Mango Juice',
                'price'=>'6000',
            ],
            [
                'id'=>194,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Apple Juice',
                'price'=>'5000',
            ],
            [
                'id'=>195,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Coffee',
                'price'=>'9000',
            ],
            [
                'id'=>196,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Dark Tea',
                'price'=>'4000',
            ],
            [
                'id'=>197,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Nescafé',
                'price'=>'9000',
            ],
            [
                'id'=>201,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Tiramisu',
                'price'=>'15000',
            ],
            [
                'id'=>202,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'CupCakes',
                'price'=>'10000',
            ],
            [
                'id'=>203,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cookies',
                'price'=>'10000',
            ],
            [
                'id'=>204,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cream Puffs',
                'price'=>'25000',
            ],
            [
                'id'=>205,
                'id_type_food'=>'1',
                'id_type_party_food'=>'2',
                'name'=>'Cheesecake',
                'price'=>'25000',
            ],

            //edit this name and price
            [
                'id'=>281,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'null',
                'price'=>'0',
            ],
            [
                'id'=>282,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>283,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>291,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>292,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>293,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>294,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>295,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>296,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>297,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>301,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>302,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>303,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>304,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],
            [
                'id'=>305,
                'id_type_food'=>'1',
                'id_type_party_food'=>'3',
                'name'=>'cake',
                'price'=>'200',
            ],


        ]);

        DB::table('locations')->insert([
            [
                'id'=>1,
                'name'=>'Angel Night',
                'location'=>'Jaramana/Rawda',
                'phone'=>'0000000',
                'price'=>'600000',
            ],
            [
                'id'=>2,
                'name'=>'Dahab Atik',
                'location'=>'Jaramana/Karamsmadi',
                'phone'=>'0000000',
                'price'=>'400000',
            ],
            [
                'id'=>3,
                'name'=>'Ararat',
                'location'=>'Damascus/Salhea',
                'phone'=>'0000000',
                'price'=>'800000',
            ],
            [
                'id'=>4,
                'name'=>'Selena',
                'location'=>'Damascus/Bab Touma',
                'phone'=>'0000000',
                'price'=>'700000',
            ],
            [
                'id'=>5,
                'name'=>'Ebla',
                'location'=>'Damascus/Alomaya Square',
                'phone'=>'0000000',
                'price'=>'1000000',
            ],

        ]);

        DB::table('restaurants')->insert([
            [
                'id'=>1,
                'name'=>'selena',
                'location'=>'Bab Touma',
                'phone'=>'6216697',
                'time_close'=>'02:30:00',
            ],
            [
                'id'=>2,
                'name'=>'ararat',
                'location'=>'Salhea',
                'phone'=>'4893621',
                'time_close'=>'02:30:00',
            ],
            [
                'id'=>3,
                'name'=>'Ebla',
                'location'=>'Alomaya Square',
                'phone'=>'6216543',
                'time_close'=>'02:30:00',
            ],
        ]);


        DB::table('events')->insert([
            [
                'id'=>1,
                'id_user'=>1,
                'id_type'=>1,
                'id_planner'=>1,
                'num_of_people'=>'100',
                'budget'=>30000,
                'id_location'=>2,
                'time_date'=>'2024-08-25 19:00:48',
                'detail'=>'dasdas',
                'type_detail'=>'1',
                'reserved'=>'reserved',
                'time_check'=>'2024-08-16 19:00:48',
                'date_change'=>'2024-08-18 19:00:48'
            ],
        ]);
    }
}
