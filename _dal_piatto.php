<?php

class Piatto
{

    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }
    public function getAll()
    {
        $sql = 'SELECT * FROM piatti ORDER BY id_piatto';
        $stmt = $this->pdo->query($sql);   //query parameter less
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $rows;
    }
    public function getAllbyTipologia($tipologia)
    {
         $sql = "SELECT * FROM piatti p JOIN tipi_piatti tp ON tp.id_tipo_piatto = p.id_tipo_piatto WHERE tp.id_tipo_piatto = ?";
        
        $stmt = $this -> pdo -> prepare($sql);
        $stmt -> execute([$tipologia]);
        
        $rows = $stmt -> fetchAll();
        
        return $rows;

    }
    public function add($nome, $descrizione, $prezzo, $disponibile, $tipo)
    {

        $sql = 'INSERT INTO piatti (nome_piatto, descrizione, prezzo, non_disponibile, id_tipo_piatto) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->pdo->prepare($sql);

        if ($tipo === 0) $piatto = 'NULL';
        $stmt->execute([$nome, $descrizione, $prezzo, $disponibile, $tipo]);
        $new_id = $this->pdo->lastInsertId();
        return $new_id;
    }



    public function getFiltered($piatto, $disponibile, $prezzo_min, $prezzo_max, $tipo)
    {


        $sql = 'SELECT * FROM piatti AS p LEFT JOIN tipi_piatti AS tp ON tp.id_tipo_piatto = p.id_tipo_piatto';
        $params = array();
        if ($disponibile == 1) {
            $sql = $sql . " WHERE disponibile=1";
        }
        if ($piatto !== '') {
            $sql = $sql . " AND nome_piatto LIKE CONCAT('%', ?, '%')";
            $params[] = $piatto;
        }
        if ($prezzo_min !== 0) {
            $sql = $sql . " AND prezzo >= ?";
            $params[] = $prezzo_min;
        }
        if ($prezzo_max !== 0) {
            $sql = $sql . " AND prezzo <= ?";
            $params[] = $prezzo_max;
        }
        if ($tipo !== 0) {
            $sql = $sql . " AND id_tipo_piatto = ?";
            $params[] = $tipo;
        }

        $sql = $sql . " ORDER BY nome_piatto";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();




        $pdo = null;

        return $rows;
    }

    public function get($id)
    {
        $sql = 'SELECT * FROM piatti WHERE id_piatto=?';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row;
    }
       public function update_disponibilità($id, $nome, $descrizione, $prezzo, $disponibile, $id_tipo_piatto)
    {
        $sql = 'UPDATE piatti SET nome_piatto=?, descrizione=?, prezzo=?, non_disponibile=?, id_tipo_piatto=? 
        WHERE id_piatto=?';
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$nome, $descrizione, $prezzo, $disponibile, $id_tipo_piatto, $id]);
    }




    public function update($id, $nome, $descrizione, $prezzo, $disponibile, $id_tipo_piatto)
    {
        $sql = 'UPDATE piatti SET nome_piatto=?, descrizione=?, prezzo=?, non_disponibile=?, id_tipo_piatto=? 
        WHERE id_piatto=?';
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$nome, $descrizione, $prezzo, $disponibile, $id_tipo_piatto, $id]);
    }

    public function delete($id_piatto)
    {

        $sql1 = 'DELETE FROM piatti as a WHERE a.id_piatto = ?';
        
        $sql2 = 'DELETE FROM allergeni_piatti ap WHERE ap.id_piatto = ?';
        

        $stmt = $this->pdo->prepare($sql2);
        $stmt->execute([$id_piatto]);

        $stmt = $this->pdo->prepare($sql1);
        $stmt->execute([$id_piatto]);
    }


    
}
