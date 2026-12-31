<?php

/*
 |--------------------------------------------------------------------------
 | Search synonyms (Bangla <-> English <-> common spellings)
 |--------------------------------------------------------------------------
 | Each group = words that mean the same thing. Searching for any one of them
 | also finds products containing the others.
 | Use single words only (no spaces). Case does not matter.
 | You can freely add more groups for your own products.
 |
 | After editing on a server with cached config run:  php artisan config:clear
 */

return [
    'groups' => [
        ['mobile', 'phone', 'smartphone', 'মোবাইল', 'ফোন', 'স্মার্টফোন'],
        ['headphone', 'headphones', 'headset', 'হেডফোন', 'হেডসেট'],
        ['earphone', 'earphones', 'earbuds', 'earbud', 'airpods', 'ইয়ারফোন', 'ইয়ারবাড', 'ইয়ারবাডস', 'এয়ারপডস'],
        ['watch', 'smartwatch', 'ঘড়ি', 'ওয়াচ', 'স্মার্টওয়াচ'],
        ['charger', 'adapter', 'adaptor', 'চার্জার', 'অ্যাডাপ্টার'],
        ['cable', 'wire', 'ক্যাবল', 'কেবল', 'তার'],
        ['power', 'পাওয়ার'],
        ['bank', 'ব্যাংক', 'ব্যাঙ্ক'],
        ['powerbank', 'পাওয়ারব্যাংক'],
        ['bluetooth', 'ব্লুটুথ', 'ব্লুটুথ'],
        ['wireless', 'ওয়্যারলেস', 'ওয়ারলেস'],
        ['speaker', 'স্পিকার', 'সাউন্ডবক্স'],
        ['trimmer', 'shaver', 'ট্রিমার', 'শেভার'],
        ['hair', 'চুল', 'হেয়ার'],
        ['dryer', 'drier', 'ড্রায়ার'],
        ['iron', 'আয়রন', 'ইস্ত্রি'],
        ['blender', 'ব্লেন্ডার', 'জুসার', 'juicer'],
        ['kettle', 'কেটলি'],
        ['fan', 'ফ্যান', 'পাখা'],
        ['light', 'lamp', 'led', 'লাইট', 'বাতি', 'ল্যাম্প', 'এলইডি'],
        ['bag', 'ব্যাগ', 'backpack', 'ব্যাকপ্যাক'],
        ['wallet', 'purse', 'ওয়ালেট', 'মানিব্যাগ'],
        ['shoe', 'shoes', 'sneaker', 'জুতা', 'স্নিকার', 'শু'],
        ['cover', 'case', 'কভার', 'কেস'],
        ['tv', 'television', 'টিভি', 'টেলিভিশন'],
        ['laptop', 'notebook', 'ল্যাপটপ'],
        ['computer', 'pc', 'কম্পিউটার', 'পিসি'],
        ['mouse', 'মাউস'],
        ['keyboard', 'কিবোর্ড', 'কীবোর্ড'],
        ['camera', 'ক্যামেরা', 'cctv', 'সিসিটিভি'],
        ['perfume', 'attar', 'fragrance', 'পারফিউম', 'আতর', 'সুগন্ধি'],
        ['chocolate', 'চকলেট', 'চকোলেট'],
        ['sunglass', 'sunglasses', 'glasses', 'সানগ্লাস', 'চশমা'],
        ['cream', 'lotion', 'ক্রিম', 'লোশন'],
        ['mosquito', 'মশা'],
        ['cooker', 'কুকার'],
        ['massager', 'massage', 'ম্যাসাজার', 'ম্যাসাজ'],
        ['gift', 'উপহার', 'গিফট'],
        ['toy', 'toys', 'খেলনা', 'টয়'],
    ],
];