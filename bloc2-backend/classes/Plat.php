<?php
require_once __DIR__ . '/Cnx.php';

// les plats / produits de la carte
class Plat
{
    public ?int $id = null;
    public string $intitule = '';
    public string $famille = '';
    public float $prix = 0.0;
    public ?string $image = null;
    public int $enCarte = 1;

    public static function toutes(): array
    {
        return Cnx::get()->query('SELECT * FROM plat ORDER BY famille, intitule')->fetchAll();
    }

    public static function chercher(int $id): ?array
    {
        $st = Cnx::get()->prepare('SELECT * FROM plat WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function parFamille(string $f): array
    {
        $st = Cnx::get()->prepare('SELECT * FROM plat WHERE famille = ? AND en_carte = 1 ORDER BY intitule');
        $st->execute([$f]);
        return $st->fetchAll();
    }

    public function enr(): int
    {
        if ($this->id === null) {
            $st = Cnx::get()->prepare(
                'INSERT INTO plat (intitule, famille, prix, image, en_carte) VALUES (?, ?, ?, ?, ?)'
            );
            $st->execute([$this->intitule, $this->famille, $this->prix, $this->image, $this->enCarte]);
            $this->id = (int) Cnx::get()->lastInsertId();
        } else {
            $st = Cnx::get()->prepare(
                'UPDATE plat SET intitule = ?, famille = ?, prix = ?, image = ?, en_carte = ? WHERE id = ?'
            );
            $st->execute([$this->intitule, $this->famille, $this->prix, $this->image, $this->enCarte, $this->id]);
        }
        return $this->id;
    }

    public function effacer(): void
    {
        if ($this->id === null) return;
        Cnx::get()->prepare('DELETE FROM plat WHERE id = ?')->execute([$this->id]);
    }
}
