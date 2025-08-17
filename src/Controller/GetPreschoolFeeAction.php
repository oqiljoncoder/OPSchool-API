<?php

namespace App\Controller;

use App\Repository\PreschoolFeeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetPreschoolFeeAction extends AbstractController
{
    public function __invoke(PreschoolFeeRepository $preschoolFeeRepository)
    {

        return $preschoolFeeRepository->findOnePreschoolFee();
    }

}