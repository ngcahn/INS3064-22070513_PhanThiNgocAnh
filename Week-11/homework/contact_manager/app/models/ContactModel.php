
<?php

require_once __DIR__ . '/Model.php';

class ContactModel extends Model
{
    private array $allowedSortColumns = [
        'id',
        'name',
        'email',
        'phone',
        'group_name',
        'created_at'
    ];

    public function findAll(
        string $search = '',
        string $group = '',
        string $sort = 'name',
        string $direction = 'ASC'
    ): array {
        if (!in_array($sort, $this->allowedSortColumns, true)) {
            $sort = 'name';
        }

        $direction = strtoupper($direction) === 'DESC'
            ? 'DESC'
            : 'ASC';

        $sql = "SELECT * FROM contacts WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (name LIKE :search_name OR email LIKE :search_email)";
            $params['search_name'] = '%' . $search . '%';
            $params['search_email'] = '%' . $search . '%';
        }

        if ($group !== '') {
            $sql .= " AND group_name = :group_name";
            $params['group_name'] = $group;
        }

        $sql .= " ORDER BY {$sort} {$direction}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM contacts WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        $contact = $stmt->fetch();

        return $contact ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO contacts
                (name, email, phone, group_name, notes)
                VALUES
                (:name, :email, :phone, :group_name, :notes)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'name' => trim($data['name']),
            'email' => trim($data['email'] ?? '') ?: null,
            'phone' => trim($data['phone'] ?? ''),
            'group_name' => $data['group_name'] ?? 'General',
            'notes' => trim($data['notes'] ?? '')
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE contacts
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    group_name = :group_name,
                    notes = :notes
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'name' => trim($data['name']),
            'email' => trim($data['email'] ?? '') ?: null,
            'phone' => trim($data['phone'] ?? ''),
            'group_name' => $data['group_name'] ?? 'General',
            'notes' => trim($data['notes'] ?? '')
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM contacts WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }
}
