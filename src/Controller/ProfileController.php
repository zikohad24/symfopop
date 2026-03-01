<?php
namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('/profile/edit', name: 'app_profile_edit')]
    public function edit(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $name = $request->request->get('name');
            $avatar = $request->request->get('avatar');

            if ($name) {
                $user->setName($name);
            }
            if ($avatar) {
                $user->setAvatar($avatar);
            }

            $em->flush();
            $this->addFlash('success', 'Perfil actualitzat!');
            return $this->redirectToRoute('app_profile_edit');
        }

        return $this->render('profile/edit.html.twig', ['user' => $user]);
    }

    #[Route('/profile/password', name: 'app_profile_password')]
    public function changePassword(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $currentPassword = $request->request->get('current_password');
            $newPassword = $request->request->get('new_password');
            $confirmPassword = $request->request->get('confirm_password');

            if (!$hasher->isPasswordValid($user, $currentPassword)) {
                $this->addFlash('danger', 'La contrasenya actual és incorrecta.');
            } elseif ($newPassword !== $confirmPassword) {
                $this->addFlash('danger', 'Les contrasenyes no coincideixen.');
            } elseif (strlen($newPassword) < 6) {
                $this->addFlash('danger', 'La contrasenya ha de tenir mínim 6 caràcters.');
            } else {
                $user->setPassword($hasher->hashPassword($user, $newPassword));
                $em->flush();
                $this->addFlash('success', 'Contrasenya canviada correctament!');
            }

            return $this->redirectToRoute('app_profile_password');
        }

        return $this->render('profile/password.html.twig');
    }
}