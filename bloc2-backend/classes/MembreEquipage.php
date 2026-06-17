<?php
require_once __DIR__ . '/Cnx.php';

// les membres d'equipage (admin, preparation, accueil)
class MembreEquipage
{
    public ?int $id = null;
    public string $nomLogin = '';
    public string $secret = '';
    public string $poste = '';

    public static function toutes(): array
    {
        return Cnx::get()->query(
            'SELECT id, nom_login, poste, cree_le FROM membre_equipage ORDER BY nom_login'
        )->fetchAll();
    }

    public static function chercher(int $id): ?array
    {
        $st = Cnx::get()->prepare('SELECT * FROM membre_equipage WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function parLogin(string $login): ?array
    {
        $st = Cnx::get()->prepare('SELECT * FROM membre_equipage WHERE nom_login = ?');
        $st->execute([$login]);
        $r = $st->fetch();
        return $r ?: null;
    }

    // tente une connexion, renvoie la ligne ou null
    public static function authentifier(string $login, string $clair): ?array
    {
        $m = self::parLogin($login);
        if (!$m) return null;
        return password_verify($clair, $m['secret_hash']) ? $m : null;
    }

    public function enr(): int
    {
        $hash = password_hash($this->secret, PASSWORD_BCRYPT);
        if ($this->id === null) {
            $st = Cnx::get()->prepare(
                'INSERT INTO membre_equipage (nom_login, secret_hash, poste) VALUES (?, ?, ?)'
            );
            $st->execute([$this->nomLogin, $hash, $this->poste]);
            $this->id = (int) Cnx::get()->lastInsertId();
        } else {
            $st = Cnx::get()->prepare(
                'UPDATE membre_equipage SET nom_login = ?, secret_hash = ?, poste = ? WHERE id = ?'
            );
            $st->execute([$this->nomLogin, $hash, $this->poste, $this->id]);
        }
        return $this->id;
    }

    public function effacer(): void
    {
        if ($this->id === null) return;
        Cnx::get()->prepare('DELETE FROM membre_equipage WHERE id = ?')->execute([$this->id]);
    }
}
