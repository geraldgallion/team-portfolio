<?php

namespace App\Controllers;

use App\Entities\MemberProfile;

class Home extends BaseController
{
    public function index(): string
    {
        $members = [
            new MemberProfile(
                'Van Gerald Gallion',
                'Lead Developer & OOP Architecture',
                'BSIS 3-B student at City College of Calapan building web applications with PHP, CodeIgniter 4, MySQL, JavaScript, and Bootstrap.',
                ['PHP', 'CodeIgniter 4', 'MySQL', 'JavaScript', 'Bootstrap', 'Git'],
                'images/picture2.webp'
            ),
            new MemberProfile(
                'Ivan George Granil',
                'Projects & School Page Developer',
                'BSIS 3-B student at City College of Calapan working on project showcases, page layout, and institutional content.',
                ['HTML', 'CSS', 'PHP', 'CodeIgniter 4', 'Bootstrap'],
                'images/picture1.jfif'
            ),
            new MemberProfile(
                'Johnpaul Ramiento',
                'Contact Validation & Developer Info',
                'BSIS 3-B student at City College of Calapan handling form validation, team details, and documentation.',
                ['PHP', 'CodeIgniter 4', 'HTML/CSS', 'Validation', 'Git'],
                'images/picture3.jfif'
            ),
        ];

        return view('home_about', [
            'title'   => 'Home & About | WEB3 Group Portfolio',
            'members' => $members,
        ]);
    }
}