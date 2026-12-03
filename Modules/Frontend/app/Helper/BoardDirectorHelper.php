<?php

namespace Modules\Frontend\app\Helper;

class BoardDirectorHelper {
    public static function defaults(): array {
        return [
            ['name' => 'Amod Bhatta', 'role' => 'Board Member', 'description' => 'Strategic leader dedicated to advancing healthcare education in Nepal.'],
            ['name' => 'Dr. Himal Bhatta', 'role' => 'Board Member', 'description' => 'Bringing medical expertise and strategic vision to our training programs.'],
            ['name' => 'Dr. Jyoti Sah', 'role' => 'Board Member', 'description' => 'Dedicated to improving healthcare outcomes through quality education and training.'],
            ['name' => 'Rajendra Chataut', 'role' => 'Board Member', 'description' => 'Passionate about building sustainable healthcare training ecosystems in Nepal.'],
        ];
    }
}
