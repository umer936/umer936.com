<?php

require_once __DIR__ . '/../ProjectCategory.php';

// Content entry conventions: see content/CONTENT_STYLE_GUIDE.md

return [
    'projects' => [
        [
            'title' => '936 Balloons - Mission: Steal the Moon',
            'text' => 'Building a 200-inch inflatable moon for a Christmas lights show, with prototype, material, and projector tests documented on an interactive project website.',
            'years' => '2026-2026',
            'categories' => [ProjectCategory::HARDWARE, ProjectCategory::SOFTWARE, ProjectCategory::INPROG],
            'link' => ['title' => 'Project & Source', 'link' => 'https://github.com/umer936/936balloons.org'],
        ],
        [
            'title' => 'Make Something Great Again',
            'text' => 'A parody of Trump\'s campaign slogan, inspired by the Straight Outta Compton meme generator. Choose a background and text: a Mars rover with "MAKE MARS GREAT AGAIN", for example.',
            'years' => '2015-2026',
            'categories' => [ProjectCategory::SOFTWARE],
            'link' => ['title' => 'Open Generator', 'link' => 'https://makesomethinggreatagain.com/'],
        ],
        [
            'title' => 'Rhythm (Project Tracker)',
            'text' => 'A personal planner for tracking goals, daily habits, and projects, with contact follow-ups to help keep in touch.',
            'years' => '2026-2026',
            'categories' => [ProjectCategory::SOFTWARE],
            'link' => ['title' => 'View App', 'link' => '/proj_tracker/'],
        ],
        [
            'title' => 'Aceso',
            'text' => 'Harnessing Technology to Support Children\'s Mental Health. Senior design project combining engineering and mental health awareness.',
            'years' => '2019-2020',
            'categories' => [ProjectCategory::COLLEGE, ProjectCategory::SOFTWARE, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'Full Blog Post', 'link' => '/blog/posts/aceso'],
        ],
        [
            'title' => '10-Keyless RGB Keyboard (EE445L Final Project)',
            'text' => 'UT Austin ECE EE445L Spring 2020 final project. Designed and built a custom keyboard with Gateron Brown switches, individually addressable RGB backlighting, USB interface, and onboard macro recording so key combos can type stored phrases on any computer. Created with Jason Stephen, Tianshu Huang, Umer Salman, and Victor Guo.',
            'years' => '2020-2020',
            'categories' => [ProjectCategory::COLLEGE, ProjectCategory::SOFTWARE, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'Full Blog Post', 'link' => '/blog/posts/ee445l-10-keyless-rgb-keyboard'],
        ],
        [
            'title' => 'Flight-Analog UV Suppression Testing (SwRI IR&D)',
            'text' => 'Contributed to research and test execution for ultraviolet suppression alternatives for spaceflight hardware and electrostatic analyzers, then used results to start vendor outreach for a potential client-facing service.',
            'years' => '2025-2025',
            'categories' => [ProjectCategory::WORK, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'In the Media', 'link' => '/blog/medias/swri-flight-analog-testing-ebonol-c'],
        ],
        [
            'title' => 'Solar Eclipse Initiative (15-R6395, 2024)',
            'text' => 'Supported the 2024 Solar Eclipse Initiative through science outreach and event engagement activities, with project outcomes documented by SwRI.',
            'years' => '2024-2024',
            'categories' => [ProjectCategory::WORK, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'In the Media', 'link' => '/blog/medias/swri-solar-eclipse-initiative-2024'],
        ],
        [
            'title' => 'Solar Eclipse Initiative (15-R6395, 2025)',
            'text' => 'Continued Solar Eclipse Initiative work in 2025 with updated outreach execution and project visibility through SwRI IR&D coverage.',
            'years' => '2025-2025',
            'categories' => [ProjectCategory::WORK, ProjectCategory::HARDWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'In the Media', 'link' => '/blog/medias/swri-solar-eclipse-initiative-2025'],
        ],
        [
            'title' => 'Prototype Cloud-Based Space Science Ops Center (15-R6277)',
            'text' => 'Helped prototype cloud-native architecture for a space science operations center, focusing on scalable services and operational flexibility.',
            'years' => '2024-2024',
            'categories' => [ProjectCategory::WORK, ProjectCategory::SOFTWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'In the Media', 'link' => '/blog/medias/swri-prototype-cloud-space-science-ops-center'],
        ],
        [
            'title' => 'New Horizons Termination Shock Preparatory Science (19-R6587)',
            'text' => 'Contributed to preparatory science and tooling updates supporting New Horizons heliophysics termination shock objectives.',
            'years' => '2025-2025',
            'categories' => [ProjectCategory::WORK, ProjectCategory::SOFTWARE, ProjectCategory::COMPLETED],
            'link' => ['title' => 'In the Media', 'link' => '/blog/medias/swri-new-horizons-termination-shock'],
        ],
        [
            'title' => 'JART',
            'text' => 'Co-created a meme organizer app with a collaborator after having the idea and checking whether anyone was already building something similar. The project was eventually discontinued.',
            'years' => '2025-2025',
            'categories' => [ProjectCategory::SOFTWARE],
        ],
        [
            'title' => 'Extemp Engine',
            'text' => 'Helped Hayk Saakian test and provide feedback for an offline RSS/article downloader for high school extemporaneous speaking prep. Had independently come up with the same idea before finding his work. The goal was to replace tubs of printouts with a searchable offline computer workflow during no-internet prep time. The project was eventually discontinued.',
            'years' => '2013-2014',
            'categories' => [ProjectCategory::SOFTWARE],
        ],
    ],
];
