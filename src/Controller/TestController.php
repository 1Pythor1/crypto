<?php
namespace App\Controller;

use App\Entity\Test\Crypto;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

use App\Entity\Enums\ECrypto;
use App\Utils\Stack;

final class TestController extends AbstractController
{
    #[Route('/test', name: 'test')]
    public function test(): Response
    {
        $crypto = new Crypto(new Stack(), ECrypto::Crypto1);
        $crypto->SetValue(5);
        $crypto->SetValue(10);
        $crypto->SetValue(11);

        return $this->render('crypto/crypto.html.twig', [
            'crypto' => $crypto->GetValue(),
            'log' => $crypto->ShowLog(),
        ]);
    }
}