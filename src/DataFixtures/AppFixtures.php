<?php

declare(strict_types = 1);

namespace App\DataFixtures;

use App\Entity\Company;
use App\Entity\Employee;
use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'password123'));
        $manager->persist($admin);

        $companiesData = ['Company1', 'Company2', 'Company3'];
        $companies = [];

        foreach ($companiesData as $name) {
            $company = new Company();
            $company->setName($name);
            $manager->persist($company);
            $companies[] = $company;
        }

        $projects = [];
        for ($i = 1; $i <= 5; $i++) {
            $project = new Project();
            $project->setName("Project $i");
            $project->setDescription("Description for project $i");
            $project->setCompany($companies[array_rand($companies)]);
            $manager->persist($project);
            $projects[] = $project;
        }

        $employeesData = [
            ['name' => 'Employee1', 'email' => 'e1@test.com'],
            ['name' => 'Employee2', 'email' => 'e2@test.com'],
            ['name' => 'Employee3', 'email' => 'e3@test.com'],
        ];

        foreach ($employeesData as $data) {
            $employee = new Employee();
            $employee->setName($data['name']);
            $employee->setEmail($data['email']);

            $randomCompany = $companies[array_rand($companies)];
            $employee->setCompany($randomCompany);

            $randomProjects = (array) array_rand($projects, rand(1, 2));
            foreach ($randomProjects as $index) {
                $employee->addProject($projects[$index]);
            }

            $manager->persist($employee);
        }

        $manager->flush();
    }
}
