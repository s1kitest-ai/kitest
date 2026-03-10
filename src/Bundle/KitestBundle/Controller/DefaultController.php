<?php

namespace Kitest\Bundle\KitestBundle\Controller;

use Pimcore\Bundle\KernelBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class DefaultController extends Controller
{
    public function indexAction(Request $request): Response
    {
        return $this->render('KitestBundle:Default:index.html.twig');
    }
}