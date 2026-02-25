<?php require_once __DIR__ . "/../config/config.php"; 

class App{
    public $host = HOST;
    public $user = USER;
    public $password = PASSWORD;
    public $dbname = DBNAME;

    public $link;

    public function __construct(){
        $this->connect();
    }
    // methode pour connection a la base de donnee
    public function connect(){
       try{
        
        $this->link = new PDO("mysql:host=".$this->host.";dbname=".$this->dbname, $this->user, $this->password);
        
    }catch(PDOException  $e){
        echo "conection failled : " .$e->getMessage() . $e->getLine();

    }
      }

      // requete pour la selection des donnees
      public function selectAll($query){
        $rows= $this->link->prepare($query);
        $rows->execute();
        $rowAll = $rows->fetchAll(PDO::FETCH_OBJ);
        if($rowAll){
            return $rowAll;
        }else{
            return false;
        }
      }
      //requete pour selctionner  une ligne
      public function selectOne($query){
        $row= $this->link->prepare($query);
        $row->execute();
        $singleRow = $row->fetch(PDO::FETCH_OBJ);
        if($singleRow){
            return $singleRow;
        }else{
            return false;
        }
      }
        //requete pour inserer des donnes 
      public function insert($query , $arr , $path){
        if($arr == "empty"){
            echo "<script>alert('please fill in all the fields');</script>";
        
        }else{
        $rowInsert= $this->link->prepare($query);
        $rowInsert->execute($this->validate($arr));
        header("location:".$path);
        echo "<script>alert('donnees enregistrees avec sucess');</script>";
    }
      }
      //requete pour modifier des donnes
      public function update($query, $arr, $path){
        if($arr == "empty"){
            echo "<script>alert('please fill in all the fields');</script>";
        
        }

        $rowUpdate= $this->link->prepare($query);
        $rowUpdate->execute($this->validate($arr));
        header("location:".$path);
      }
      

      //requete pour supprimer des donnes
        public function delete($query, $path){
        $rowDelete= $this->link->prepare($query);
        $rowDelete->execute();
        header("location:".$path);
      }

      //requete pour le register

       public function register($query , $arr , $path){
        if($arr == false){
            echo "<script>alert('please fill in all the fields');</script>";
        
        }else{
        $rowRegister= $this->link->prepare($query);
        $rowRegister->execute($this->validate($arr));
        header("location:".$path);
        }
      }

      //requete pour le login

       public function login($query , $data , $path){

        $rowLogin= $this->link->prepare($query);
        $rowLogin->execute();
        $loginData = $rowLogin->fetch(PDO::FETCH_ASSOC);
        if($rowLogin->rowCount()>0){
            if(password_verify($data['password'], $loginData['password'])){

                $_SESSION['username'] = $loginData['username'];
                $_SESSION['email'] = $loginData['email'];
                $_SESSION['users_id'] = $loginData['users_id'];
        
                header("location:".$path);
                exit;

            }
        }
    }

       //requete pour la validation des sessions 

       

      //requete pour la validation des donnes
      public function validate($arr){
       
        if (in_array("", $arr , true)) {
            return false ;
        }else{
        return $arr;
        }
    }
    }

$myObj = new App();
?>