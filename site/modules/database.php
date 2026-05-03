<?php

class Database
{
    private PDO $pdo;

    public function __construct($path)
    {
        $this->pdo = new PDO('sqlite:' . $path);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function Execute($sql)
    {
        return $this->pdo->exec($sql);
    }

    public function Fetch($sql)
    {
        $statement = $this->pdo->query($sql);
        return $statement->fetchAll();
    }

    public function Create($table, $data)
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($column) => ':' . $column, $columns);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->identifier($table),
            implode(', ', array_map([$this, 'identifier'], $columns)),
            implode(', ', $placeholders)
        );

        $statement = $this->pdo->prepare($sql);
        $statement->execute($data);

        return (int) $this->pdo->lastInsertId();
    }

    public function Read($table, $id)
    {
        $sql = sprintf('SELECT * FROM %s WHERE id = :id', $this->identifier($table));
        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->fetch();
    }

    public function Update($table, $id, $data)
    {
        $assignments = [];
        foreach (array_keys($data) as $column) {
            $assignments[] = $this->identifier($column) . ' = :' . $column;
        }

        $sql = sprintf(
            'UPDATE %s SET %s WHERE id = :id',
            $this->identifier($table),
            implode(', ', $assignments)
        );

        $data['id'] = $id;
        $statement = $this->pdo->prepare($sql);

        return $statement->execute($data);
    }

    public function Delete($table, $id)
    {
        $sql = sprintf('DELETE FROM %s WHERE id = :id', $this->identifier($table));
        $statement = $this->pdo->prepare($sql);

        return $statement->execute(['id' => $id]);
    }

    public function Count($table)
    {
        $sql = sprintf('SELECT COUNT(*) AS count FROM %s', $this->identifier($table));
        $statement = $this->pdo->query($sql);
        $row = $statement->fetch();

        return (int) $row['count'];
    }

    private function identifier($value)
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $value)) {
            throw new InvalidArgumentException('Invalid SQL identifier: ' . $value);
        }

        return $value;
    }
}
