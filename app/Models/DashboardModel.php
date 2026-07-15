<?php

class DashboardModel extends Model
{
    public function hero()
    {
        return [

            'badge' => '🇯🇵 Learn With EMU',

            'title' => 'Belajar Bahasa Jepang dari Nol',

            'description' => 'Pelajari Hiragana, Katakana, Kosakata, Tata Bahasa hingga Quiz.',

            'button' => 'Mulai Belajar'

        ];
    }

    public function menu()
    {
        return [

            [

                'title' => 'Hiragana',

                'icon' => 'あ',

                'description' => 'Pelajari huruf dasar Hiragana',

                'url' => url('materials')

            ],

            [

                'title' => 'Katakanaa',

                'icon' => 'ア',

                'description' => 'Pelajari huruf dasar Katakana',

                'url' => url('materials')

            ],

            [

                'title' => 'Materi',

                'icon' => '📚',

                'description' => 'Materi JLPT N5',

                'url' => url('materials')

            ],

            [

                'title' => 'Dictionary',

                'icon' => '📖',

                'description' => 'Kamus Jepang',

                'url' => url('dictionary')

            ],

            [

                'title' => 'Flashcard',

                'icon' => '🃏',

                'description' => 'Belajar dengan kartu',

                'url' => url('flashcard')

            ],

            [

                'title' => 'Quiz',

                'icon' => '📝',

                'description' => 'Latihan soal',

                'url' => url('quiz')

            ]

        ];
    }

    public function community()
    {
        return [

            'title' => 'Komunitas LearnWith.EMU',

            'members' => 460,

            'button' => 'Gabung Sekarang'

        ];
    }
}