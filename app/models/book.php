<?php

declare(strict_types=1);

final class BookModel extends BaseModel
{
    public function availableForStudents(int $limit, int $offset): array
    {
        $statement = $this->db->prepare(
            'SELECT id, isbn, title, author, category, available_copies, total_copies
             FROM books
             WHERE is_active = 1 AND available_copies > 0
             ORDER BY title ASC
             LIMIT :limit OFFSET :offset'
        );
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public function availableForStudentsCount(): int
    {
        $statement = $this->db->query(
            'SELECT COUNT(*)
             FROM books
             WHERE is_active = 1 AND available_copies > 0'
        );
        return (int) $statement->fetchColumn();
    }

    public function search(string $search, int $limit, int $offset): array
    {
        $search = trim($search);
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE (isbn LIKE :isbn_search OR title LIKE :title_search OR author LIKE :author_search OR category LIKE :category_search)';
            $match = '%' . $search . '%';
            $params = [
                'isbn_search' => $match,
                'title_search' => $match,
                'author_search' => $match,
                'category_search' => $match,
            ];
        }
        $params['limit'] = $limit;
        $params['offset'] = $offset;
        $statement = $this->db->prepare(
            'SELECT * FROM books' . $where . '
             ORDER BY title ASC
             LIMIT :limit OFFSET :offset'
        );
        foreach ($params as $key => $value) {
            $statement->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $statement->execute();
        return $statement->fetchAll();
    }

    public function count(string $search): int
    {
        $search = trim($search);
        $params = [];
        $where = '';
        if ($search !== '') {
            $where = ' WHERE (isbn LIKE :isbn_search OR title LIKE :title_search OR author LIKE :author_search OR category LIKE :category_search)';
            $match = '%' . $search . '%';
            $params = [
                'isbn_search' => $match,
                'title_search' => $match,
                'author_search' => $match,
                'category_search' => $match,
            ];
        }
        $statement = $this->db->prepare('SELECT COUNT(*) FROM books' . $where);
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM books WHERE id=:id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function isbnExists(string $isbn, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM books WHERE isbn=:isbn';
        $params = ['isbn' => $isbn];
        if ($exceptId !== null) {
            $sql .= ' AND id<>:except_id';
            $params['except_id'] = $exceptId;
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO books (isbn,title,author,category,publisher,publication_year,total_copies,available_copies,is_active)
             VALUES (:isbn,:title,:author,:category,:publisher,:publication_year,:total_copies,:available_copies,:is_active)'
        );
        $statement->execute([
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category' => $data['category'],
            'publisher' => $data['publisher'] !== '' ? $data['publisher'] : null,
            'publication_year' => $data['publication_year'],
            'total_copies' => $data['total_copies'],
            'available_copies' => $data['available_copies'],
            'is_active' => $data['is_active'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = $this->db->prepare(
            'UPDATE books
             SET isbn=:isbn,title=:title,author=:author,category=:category,publisher=:publisher,
                 publication_year=:publication_year,total_copies=:total_copies,
                 available_copies=:available_copies,is_active=:is_active
             WHERE id=:id'
        );
        return $statement->execute([
            'id' => $id,
            'isbn' => $data['isbn'],
            'title' => $data['title'],
            'author' => $data['author'],
            'category' => $data['category'],
            'publisher' => $data['publisher'] !== '' ? $data['publisher'] : null,
            'publication_year' => $data['publication_year'],
            'total_copies' => $data['total_copies'],
            'available_copies' => $data['available_copies'],
            'is_active' => $data['is_active'],
        ]);
    }

    public function borrowingCount(int $id): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM borrowings WHERE book_id=:id');
        $statement->execute(['id' => $id]);
        return (int) $statement->fetchColumn();
    }

    public function activeLoanCount(int $id): int
    {
        $statement = $this->db->prepare(
            "SELECT COUNT(*) FROM borrowings WHERE book_id=:id AND status='borrowed'"
        );
        $statement->execute(['id' => $id]);
        return (int) $statement->fetchColumn();
    }

    public function deactivate(int $id): bool
    {
        $statement = $this->db->prepare('UPDATE books SET is_active=0 WHERE id=:id');
        return $statement->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM books WHERE id=:id');
        return $statement->execute(['id' => $id]);
    }
}