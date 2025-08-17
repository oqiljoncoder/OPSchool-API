<?php

namespace App\Controller;

use App\Repository\SchoolFeeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GetSchoolFeeAction extends AbstractController
{
    public function __invoke(SchoolFeeRepository $feeRepository)
    {

        return $feeRepository->findOneSchoolFee();
    }

}