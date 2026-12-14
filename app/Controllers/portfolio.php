<?php

namespace App\Controllers;

use App\Entities\MemberProfile;

class Portfolio extends BaseController
{
    public function projects(): string
    {
        $projects = [
            [
                'title'   => 'BAON — Student Budget & Expense Tracker',
                'role'    => 'Web & Database Application',
                'summary' => 'Tracks daily student allowances, expenses, and savings goals with a clean dashboard and organized Git workflow.',
                'stack'   => ['PHP', 'CodeIgniter 4', 'MySQL', 'Bootstrap'],
            ],
            [
                'title'   => 'HardwareOS — Supply Chain & POS System',
                'role'    => 'Inventory & Sales Management',
                'summary' => 'Supports hardware inventory restocking, supplier records, and point-of-sale transactions with role-based views.',
                'stack'   => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
            ],
            [
                'title'   => 'AgriFlow — Agricultural Supply & Delivery System',
                'role'    => 'Group System Proposal',
                'summary' => 'Streamlines stock monitoring and delivery coordination for agricultural supplies in Calapan City.',
                'stack'   => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL'],
            ],
        ];

        return view('projects', [
            'title'    => 'Projects | WEB3 Group Portfolio',
            'projects' => $projects,
        ]);
    }

    public function school(): string
    {
        $schoolInfo = [
            'name'       => 'City College of Calapan',
            'location'   => 'Barangay Guinobatan, Calapan City, Oriental Mindoro',
            'program'    => 'Bachelor of Science in Information Systems (BSIS)',
            'vision'     => 'A premier local institution of higher learning committed to academic excellence, innovation, and community development.',
            'mission'    => 'To provide accessible, quality, and relevant education that equips learners with technical competence, ethical values, and lifelong learning skills.',
            'philosophy' => 'Grounded in holistic formation, service to the community, and integrity in pursuit of knowledge and societal progress.',
        ];

        return view('school', [
            'title'  => 'Our School | WEB3 Group Portfolio',
            'school' => $schoolInfo,
        ]);
    }

    public function developers(): string
    {
        $developers = [
            new MemberProfile(
                'Van Gerald Gallion',
                'Lead Developer & OOP Architecture',
                'BSIS 3-B student at City College of Calapan focused on backend/OOP structure, CodeIgniter 4 architecture, and Git workflow.',
                ['PHP', 'CodeIgniter 4', 'MySQL', 'JavaScript', 'Git'],
                'images/picture1.jfif'
            ),
            new MemberProfile(
                'Ivan George Granil',
                'Projects & School Page Developer',
                'BSIS 3-B student at City College of Calapan building project cards, showcase layouts, and school information sections.',
                ['HTML', 'CSS', 'PHP', 'CodeIgniter 4', 'Bootstrap'],
                'images/picture2.webp'
            ),
            new MemberProfile(
                'Johnpaul Ramiento',
                'Contact Validation & Developer Info',
                'BSIS 3-B student at City College of Calapan implementing form validation, developer profiles, and repository documentation.',
                ['PHP', 'CodeIgniter 4', 'Form Validation', 'HTML/CSS', 'Git'],
                'images/picture3.jfif'
            ),
        ];

        return view('developers', [
            'title'      => 'Developer Info | WEB3 Group Portfolio',
            'developers' => $developers,
        ]);
    }

    public function contact(): string
    {
        return view('contact', [
            'title'      => 'Contact | WEB3 Group Portfolio',
            'validation' => \Config\Services::validation(),
            'submitted'  => false,
            'sentData'   => [],
        ]);
    }

    public function submitContact(): string
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email'     => 'required|valid_email|max_length[150]',
            'subject'   => 'required|min_length[3]|max_length[150]',
            'message'   => 'required|min_length[10]|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return view('contact', [
                'title'      => 'Contact | WEB3 Group Portfolio',
                'validation' => $this->validator,
                'submitted'  => false,
                'sentData'   => [],
            ]);
        }

        // Validated only; intentionally not saved to database
        $sentData = [
            'full_name' => (string) $this->request->getPost('full_name'),
            'email'     => (string) $this->request->getPost('email'),
            'subject'   => (string) $this->request->getPost('subject'),
            'message'   => (string) $this->request->getPost('message'),
        ];

        return view('contact', [
            'title'      => 'Contact | WEB3 Group Portfolio',
            'validation' => \Config\Services::validation(),
            'submitted'  => true,
            'sentData'   => $sentData,
        ]);
    }
}