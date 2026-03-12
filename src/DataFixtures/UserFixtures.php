<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ADMIN
        $admin = new User();
        $admin->setEmail('admin@test.com')
            ->setFirstname('Admin')
            ->setLastname('Root')
            ->setRoles(['ROLE_ADMIN']);

        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'admin123')
        );

        $manager->persist($admin);

        // MANAGER
        $managerUser = new User();
        $managerUser->setEmail('manager@test.com')
            ->setFirstname('Manager')
            ->setLastname('User')
            ->setRoles(['ROLE_MANAGER']);

        $managerUser->setPassword(
            $this->passwordHasher->hashPassword($managerUser, 'manager123')
        );

        $manager->persist($managerUser);

        // USER
        $user = new User();
        $user->setEmail('user@test.com')
            ->setFirstname('User')
            ->setLastname('Test')
            ->setRoles(['ROLE_USER']);

        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'user123')
        );

        $manager->persist($user);

        $manager->flush();
    }
}
