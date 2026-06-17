<?php
require_once __DIR__ . '/Cnx.php';

// les bons de commande (ce que le client a commandé)
// statuts : nouveau -> en_cours -> prete -> remise
class Bon
{
    public ?int $id = null;
    public int $numClient = 0;
    public string $mode = 'sur_place';
    public float $montant = 0.0;
    public string $etat = 'nouveau';

    public static function chercher(int $id): ?array
    {
        $st = Cnx::get()->prepare('SELECT * FROM bon WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ?: null;
    }

    public static function aFairePourLaCuisine(): array
    {
        // les bons nouveaux ou en cours
        $st = Cnx::get()->prepare(
            "SELECT * FROM bon WHERE etat IN ('nouveau','en_cours') ORDER BY horodatage ASC"
        );
        $st->execute();
        return $st->fetchAll();
    }

    public static function pretesAuComptoir(): array
    {
        $st = Cnx::get()->prepare("SELECT * FROM bon WHERE etat = 'prete' ORDER BY horodatage ASC");
        $st->execute();
        return $st->fetchAll();
    }

    public function enr(): int
    {
        if ($this->id === null) {
            $st = Cnx::get()->prepare(
                'INSERT INTO bon (num_client, mode, montant, etat) VALUES (?, ?, ?, ?)'
            );
            $st->execute([$this->numClient, $this->mode, $this->montant, $this->etat]);
            $this->id = (int) Cnx::get()->lastInsertId();
        } else {
            $st = Cnx::get()->prepare(
                'UPDATE bon SET num_client = ?, mode = ?, montant = ?, etat = ? WHERE id = ?'
            );
            $st->execute([$this->numClient, $this->mode, $this->montant, $this->etat, $this->id]);
        }
        return $this->id;
    }

    public function changerEtat(string $vers): void
    {
        if (!in_array($vers, ['en_cours', 'prete', 'remise'], true)) return;
        // si on remet on tag aussi l'heure de remise
        if ($vers === 'remise') {
            Cnx::get()->prepare('UPDATE bon SET etat = ?, livre_le = NOW() WHERE id = ?')
                ->execute([$vers, $this->id]);
        } else {
            Cnx::get()->prepare('UPDATE bon SET etat = ? WHERE id = ?')
                ->execute([$vers, $this->id]);
        }
        $this->etat = $vers;
    }

    public static function poserLigne(int $bonId, string $designation, float $prix, int $qte = 1): void
    {
        Cnx::get()->prepare(
            'INSERT INTO bon_ligne (bon_id, designation, prix_unit, qte) VALUES (?, ?, ?, ?)'
        )->execute([$bonId, $designation, $prix, $qte]);
    }
}
