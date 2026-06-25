<?php

declare(strict_types=1);

namespace App\Models;

final class UserAgreementAcceptanceModel extends BaseModel
{
    public function create(array $data): void
    {
        $statement = $this->db()->prepare(
            'INSERT INTO user_agreement_acceptances (
                user_id,
                document_key,
                document_version,
                accepted_at,
                ip_address,
                user_agent,
                created_at
             ) VALUES (
                :user_id,
                :document_key,
                :document_version,
                :accepted_at,
                :ip_address,
                :user_agent,
                NOW()
             )'
        );

        $statement->execute([
            'user_id' => $data['user_id'],
            'document_key' => $data['document_key'],
            'document_version' => $data['document_version'],
            'accepted_at' => $data['accepted_at'],
            'ip_address' => $data['ip_address'],
            'user_agent' => $data['user_agent'],
        ]);
    }
}
