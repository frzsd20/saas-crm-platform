<?php

namespace App\Services;

use App\Models\Company;
use App\Interfaces\CompanyRepositoryInterface;

class CompanyService
{
    public function __construct(
        protected CompanyRepositoryInterface $companyRepository
    ) {}

    public function getAll()
    {
        return $this->companyRepository->getAll();
    }

    public function create(array $data): Company
    {
        return $this->companyRepository->create($data);
    }

    public function find(string $id): ?Company
    {
        return $this->companyRepository->findById($id);
    }

    public function update(Company $company, array $data): Company
    {
        return $this->companyRepository->update($company, $data);
    }

    public function delete(Company $company): bool
    {
        return $this->companyRepository->delete($company);
    }
}