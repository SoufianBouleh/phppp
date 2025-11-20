<?php

class Allergene
{
    
    private $piatto;
    private $pdo;
    public function __construct($pdo)  {
        $this->pdo=$pdo;
    }
    public function getAll() 
    {
        $sql = 'SELECT * FROM allergeni ORDER BY nome_piatto';
       $stmt = $this->pdo->query($sql);   //query parameter less
         $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
         return $rows;
    }
      public function getAllbyTipologia($tipologia) 
    {
       return $this->getFiltered('',0,0,0,$tipologia);
    }

    

       public function getFiltered($piatto,$disponibile,$prezzo_min,$prezzo_max,$tipo) 
    {


     $sql = 'SELECT * FROM piatti AS p LEFT JOIN tipi_piatti AS tp ON tp.id_tipo_piatto = p.id_tipo_piatto'; 
    $params = array();
   if($disponibile == 1){
    $sql = $sql . " WHERE disponibile=1";
    }
    if($piatto !== ''){
    $sql = $sql . " AND nome_piatto LIKE CONCAT('%', ?, '%')";
    $params[] = $piatto;
    } 
    if($prezzo_min !== 0){
    $sql = $sql . " AND prezzo >= ?";
    $params[] = $prezzo_min;
   }
   if($prezzo_max !== 0){
    $sql = $sql . " AND prezzo <= ?";
    $params[] = $prezzo_max;
   }
   if($tipo !== 0){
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

       public function get($id_piatto) 
    {
         $sql = 'SELECT * FROM allergeni WHERE id_piatto=?';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id_piatto]);
        $row = $stmt->fetch();
        return $row;
    }


       public function create($nome) 
    {
        $sql = 'INSERT INTO allergeni (nome) VALUES (?)';
    $stmt =$this->pdo->prepare($sql);
    $stmt->execute([$nome]);
    }

    
       public function update($nome,$id) 
    {
         $sql = 'UPDATE allergene SET nome=?
        WHERE id=?';
    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([$nome,$id]);

    }

        public function delete($id) 
    {
         $id = intval($_GET['id'] ??0);

    $sql = 'DELETE FROM piatti WHERE id_piatto=?';
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$id]);
    }

    public function getAllByPiatto($id_piatto)
    {
       $sql = 'SELECT a.* 
        FROM allergeni AS a INNER JOIN allergeni_piatti AS ap ON a.id_allergeni=ap.id_allergene
        WHERE ap.id_piatto=? ORDER by a.nome';

       $stmt = $this->pdo->prepare($sql);
      $stmt->execute([$id_piatto]);
      $rows = $stmt->fetchAll();

      return $rows;

    }
    
}