<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // ========== ОСНОВНЫЕ РАЗДЕЛЫ ==========
            [
                'name' => '⚔️ МИР ШАМАН КИНГ',
                'slug' => 'shaman-king-world',
                'description' => 'Всё о вселенной Shaman King: аниме, манга, персонажи, сюжет',
                'icon' => '⚔️',
                'order' => 1,
                'parent_id' => null
            ],
            [
                'name' => '📖 ТВОРЧЕСТВО',
                'slug' => 'creativity',
                'description' => 'Фанфики, арты, видео, переводы и другое творчество',
                'icon' => '📖',
                'order' => 2,
                'parent_id' => null
            ],
            [
                'name' => '💬 ОБЩЕНИЕ',
                'slug' => 'communication',
                'description' => 'Общение на любые темы, знакомства, флудилка',
                'icon' => '💬',
                'order' => 3,
                'parent_id' => null
            ],
            [
                'name' => '🎮 ИГРЫ И УВЛЕЧЕНИЯ',
                'slug' => 'games-hobbies',
                'description' => 'Видеоигры, настолки, аниме, музыка, кино',
                'icon' => '🎮',
                'order' => 4,
                'parent_id' => null
            ],
            [
                'name' => '🛠️ ФОРУМ И ПОМОЩЬ',
                'slug' => 'forum-help',
                'description' => 'Вопросы по форуму, предложения, помощь новичкам',
                'icon' => '🛠️',
                'order' => 5,
                'parent_id' => null
            ],
            
            // ========== ПОДРАЗДЕЛЫ "МИР ШАМАН КИНГ" ==========
            [
                'name' => '🔥 Обсуждение аниме',
                'slug' => 'anime-discussion',
                'description' => 'Обсуждаем сериалы, фильмы, OVA, новости аниме',
                'icon' => '🔥',
                'order' => 1,
                'parent_id' => 1
            ],
            [
                'name' => '📚 Манга и ранобэ',
                'slug' => 'manga-discussion',
                'description' => 'Обсуждение манги, спин-оффов, новых глав',
                'icon' => '📚',
                'order' => 2,
                'parent_id' => 1
            ],
            [
                'name' => '⭐ Персонажи',
                'slug' => 'characters',
                'description' => 'Йо, Хао, Анна, Рен, Хорохоро и другие',
                'icon' => '⭐',
                'order' => 3,
                'parent_id' => 1
            ],
            [
                'name' => '🌍 Теории и анализ',
                'slug' => 'theories',
                'description' => 'Теории о сюжете, анализ персонажей, споры',
                'icon' => '🌍',
                'order' => 4,
                'parent_id' => 1
            ],
            [
                'name' => '📰 Новости проекта',
                'slug' => 'project-news',
                'description' => 'Новости о новых экранизациях, игре, мерче',
                'icon' => '📰',
                'order' => 5,
                'parent_id' => 1
            ],
            
            // ========== ПОДРАЗДЕЛЫ "ТВОРЧЕСТВО" ==========
            [
                'name' => '✍️ Фанфики',
                'slug' => 'fanfics',
                'description' => 'Наши авторы и их истории',
                'icon' => '✍️',
                'order' => 1,
                'parent_id' => 2
            ],
            [
                'name' => '🎨 Фан-арт',
                'slug' => 'fan-art',
                'description' => 'Рисунки, комиксы, графика',
                'icon' => '🎨',
                'order' => 2,
                'parent_id' => 2
            ],
            [
                'name' => '🎬 Видео и AMV',
                'slug' => 'video-amv',
                'description' => 'Видеомонтажи, нарезки, AMV',
                'icon' => '🎬',
                'order' => 3,
                'parent_id' => 2
            ],
            [
                'name' => '🌐 Переводы',
                'slug' => 'translations',
                'description' => 'Переводы манги, статей, интервью',
                'icon' => '🌐',
                'order' => 4,
                'parent_id' => 2
            ],
            
            // ========== ПОДРАЗДЕЛЫ "ОБЩЕНИЕ" ==========
            [
                'name' => '💭 Флудилка',
                'slug' => 'chat',
                'description' => 'Общение на любые темы, знакомства',
                'icon' => '💭',
                'order' => 1,
                'parent_id' => 3
            ],
            [
                'name' => '📸 Фото и жизнь',
                'slug' => 'photo-life',
                'description' => 'Делимся фотографиями, историями из жизни',
                'icon' => '📸',
                'order' => 2,
                'parent_id' => 3
            ],
            [
                'name' => '🎉 Поздравления',
                'slug' => 'congratulations',
                'description' => 'Поздравляем с ДР, праздниками',
                'icon' => '🎉',
                'order' => 3,
                'parent_id' => 3
            ],
            
            // ========== ПОДРАЗДЕЛЫ "ИГРЫ И УВЛЕЧЕНИЯ" ==========
            [
                'name' => '🎮 Видеоигры',
                'slug' => 'video-games',
                'description' => 'Игры по Shaman King и другие',
                'icon' => '🎮',
                'order' => 1,
                'parent_id' => 4
            ],
            [
                'name' => '🎬 Аниме и манга (другое)',
                'slug' => 'other-anime',
                'description' => 'Обсуждение других аниме и манги',
                'icon' => '🎬',
                'order' => 2,
                'parent_id' => 4
            ],
            [
                'name' => '🎵 Музыка',
                'slug' => 'music',
                'description' => 'Любимые исполнители, OST Shaman King',
                'icon' => '🎵',
                'order' => 3,
                'parent_id' => 4
            ],
            [
                'name' => '🏆 Хобби и увлечения',
                'slug' => 'hobbies',
                'description' => 'Спорт, рисование, коллекционирование',
                'icon' => '🏆',
                'order' => 4,
                'parent_id' => 4
            ],
            
            // ========== ПОДРАЗДЕЛЫ "ФОРУМ И ПОМОЩЬ" ==========
            [
                'name' => '❓ Вопросы и помощь',
                'slug' => 'help',
                'description' => 'Помощь новичкам, вопросы по форуму',
                'icon' => '❓',
                'order' => 1,
                'parent_id' => 5
            ],
            [
                'name' => '💡 Предложения',
                'slug' => 'suggestions',
                'description' => 'Ваши идеи по развитию форума',
                'icon' => '💡',
                'order' => 2,
                'parent_id' => 5
            ],
            [
                'name' => '📢 Объявления',
                'slug' => 'announcements',
                'description' => 'Новости и объявления форума',
                'icon' => '📢',
                'order' => 3,
                'parent_id' => 5
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
        
    }
}