<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'role' => 'admin',
            'name' => 'juan',
            'surname' => 'perez',
            'nick' => 'juanpi',
            'email' => 'juan.perez@example.com',
            'password' => Hash::make('123'),
            'image' => null,
        ]);
        DB::table('users')->insert([
            'role' => 'user',
            'name' => 'maria',
            'surname' => 'lopez',
            'nick' => 'mari',
            'email' => 'maria.lopez@example.com',
            'password' => Hash::make('123'),
            'image' => null,
        ]);
        DB::table('users')->insert([
            'role' => 'user',
            'name' => 'ana',
            'surname' => 'garcia',
            'nick' => 'anita',
            'email' => 'ana.garcia@example.com',
            'password' => Hash::make('123'),
            'image' => null,
        ]);


        // DB::table('images')->insert([
        //     ['user_id' => 1,'image_path' => 'path/to/image1.jpg','description' => 'imagen 111  de juan'],
        //     ['user_id' => 1,'image_path' => 'path/to/image2.jpg','description' => 'imagen 222 de juan'],
        //     ['user_id' => 2,'image_path' => 'path/to/image3.jpg','description' => 'imagen 333 de maria'],
        //     ['user_id' => 3,'image_path' => 'path/to/image4.jpg','description' => 'imagen 444 de ana'],
        // ]);




        // DB::table('comments')->insert([
        //     ['user_id' => 2,'image_id' => 1,'content' => 'soy maria yme gusta esta imagen de juan'],
        //     ['user_id' => 3,'image_id' => 1,'content' => 'soy ana y esta imagen es muy bonita de juan',],
        //     ['user_id' => 1,'image_id' => 3,'content' => 'soy juan y me gusta esta imagen de maria',]
        // ]);


        // DB::table('likes')->insert([
        //     ['user_id' => 2, 'image_id' => 1],
        //     ['user_id' => 3, 'image_id' => 1],
        //     ['user_id' => 1, 'image_id' => 3],
        //     ['user_id' => 3, 'image_id' => 2],
        //     ['user_id' => 2, 'image_id' => 4],
        // ]);


    }
}
