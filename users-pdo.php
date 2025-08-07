 <!-- REQUETES SQL PDO  -->
 <?php

    // Rapporte toutes les erreurs PHP
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);



    // TODO :

    // HASH PASSWORDS -> done
    // reécrire update() -> done
    // htmlspecialchars -> done
    // ob_clean()
    // vider le cache





    class User
    {
        private $dbco;
        private $id;

        public $login;
        public $prenom;
        public $nom;
        public $logged;

        // Est appelée automatiquement lors de l’initialisation de notre User.
        // Initialise les différents attributs de notre User.
        public function __construct()
        {
            //On essaie de se connecter
            try {
                $this->dbco = new PDO("mysql:host=localhost;dbname=module_connection", 'root', '');
                //On définit le mode d'erreur de PDO sur Exception
                $this->dbco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // echo 'Connexion à la base de données réussie<br>';
            }

            /*On capture les exceptions si une exception est lancée et on affiche
        les informations relatives à celle-ci*/ catch (PDOException $e) {
                echo "Erreur : " . $e->getMessage() . "<br>";
                exit();
            }
        }

        // Crée l'utilisateur dans la BDD, retourne les informations de l'utilisateur    
        public function register($login, $password, $prenom, $nom)
        {

            // On interroge la BDD pour ne pas créer de doublons de logins
            //on prepare la requete SQL
            $verif = $this->dbco->prepare("SELECT login FROM utilisateurs WHERE login = ?");
            //On execute la requete
            $verif->execute(array($login));
            // On fait sortir les resultats
            $verifResult = $verif->fetchAll(PDO::FETCH_ASSOC);

            // Si le login demandé n'existe pas: 
            // 1: on enregistre l'utilisateur
            // 2 :puis on retourne les infos du compte en BDD
            if ($verifResult === []) {

                // 1:Insertion du nouvel utilisateur dans la base de données

                // Préparation de la requete
                $insert = $this->dbco->prepare("INSERT INTO utilisateurs (login,password,prenom,nom) VALUES (?,?,?,?)");
                // Execution de la requete avec hashage ARGON2ID du mdp
                $insert->execute(array($login, password_hash($password, PASSWORD_BCRYPT), $prenom, $nom));
                $_SESSION['message'] = "Utilisateur créé: " . $login . "<br>";


                // 2: Récupération des infos en BDD

                // Préparation de la requete
                $data = $this->dbco->prepare("SELECT * FROM utilisateurs WHERE login = ?;");
                // Exécution de la requete
                $data->execute(array($login));
                // Extraction des données
                $result = $data->fetchAll(PDO::FETCH_ASSOC);
                // on retourne les informations de l'utilisateur (BDD) dans un tableau associatif
                return [
                    $result[0]['id'],
                    $result[0]['login'],
                    $result[0]['password'],
                    $result[0]['prenom'],
                    $result[0]['nom']
                ];
            }


            // Si login existe déjà on affiche une erreur
            else {
                $_SESSION['message'] = "Utilisateur " . $login . " indisponible ! <br>";
                return false;
            }
        }


        // Connecte l’utilisateur, et donne aux attributs de la classe 
        // les valeurs correspondantes à celles de l’utilisateur connecté.
        public function connect($login, $password)
        {

            // Selection des champs de l'utilisateur en fonction du login
            // Préparation de la requete
            $select = $this->dbco->prepare("SELECT * FROM utilisateurs WHERE login=? ");
            // Exécution de la requete
            $select->execute(array($login));
            // Extraction des données
            $result = $select->fetchAll(PDO::FETCH_ASSOC);


            // On verifie le login puis le mdp:
            // Si aucun tel login dans le resultat de la requete
            if ($result === []) {
                $_SESSION['message'] = "Aucun utilisateur associé à ce login<br>";
            }

            // Si le login existe dans la BDD
            else {

                // on verifie le mdp par rapport au hash dans la BDD
                if (!password_verify($password, $result[0]['password'])) {
                    $_SESSION['message'] = "Erreur: mot de passe invalide<br>";
                    return [
                        'id' => $this->getId(),
                        'logged' => false,
                        'login' => $this->login,
                        'prenom' => $this->prenom,
                        'nom' => $this->nom,
                    ];

                }

                // Si OK, on accepte la connection
                else {
                    $this->logged = true;
                    $_SESSION['message'] = "Vous êtes connectés en tant que " . $login . "<br>";

                    // Assignation des propriétés de l'objet en fonction de la BDD
                    $this->id = $result[0]['id'];
                    $this->login = $result[0]['login'];
                    $this->prenom = $result[0]['prenom'];
                    $this->nom = $result[0]['nom'];

                    return [
                        'id' => $this->getId(),
                        'logged' => true,
                        'login' => $this->login,
                        'prenom' => $this->prenom,
                        'nom' => $this->nom,
                    ];

                }
            }
        }


        // Déconnecte l’utilisateur
        public function disconnect()
        {
            // Si déjà loggé
            if ($this->logged === true) {
                $this->logged = false;
                $_SESSION['message'] =  "Utilisateur " . $this->login . " déconnecté avec succès.<br>";
            }
            // sinon
            else {
                $_SESSION['message'] = "Aucun utilisateur connecté.<br>";
            }
        }


        // Supprime ET déconnecte un utilisateur
        public function delete()
        {

            $this->disconnect();
            $delete = $this->dbco->prepare("DELETE FROM utilisateurs WHERE id = ?");
            $delete->execute(array($this->id));

            $_SESSION['message'] = "Utilisateur " . $this->login . " supprimé avec succès.<br>";
        }

        // Met à jour les attributs de l’objet, et modifie les 
        // informations en base de données.
        public function update($login, $password, $firstname, $lastname)
        {
            // On interroge la BDD pour ne pas créer de doublons de logins
            //on prepare la requete SQL
            $verif = $this->dbco->prepare("SELECT login FROM utilisateurs WHERE login = ?");
            //On execute la requete
            $verif->execute(array($login));
            // On fait sortir les resultats
            $verifResult = $verif->fetchAll(PDO::FETCH_ASSOC);
            if ($verifResult === null) {       
                $update = $this->dbco->prepare("UPDATE utilisateurs SET 
                                                        login=?,
                                                        password=?,
                                                        prenom=?,
                                                        nom=?
                                                        WHERE id=?");
                $update->execute(array($login, password_hash($password, PASSWORD_BCRYPT), $firstname, $lastname, $this->id));
                return true;
                $_SESSION['message'] = "Utilisateur mis a jour avec succès.<br>";
            }
            else {
                $_SESSION['message'] = "Utilisateur " . $login . " non disponible<br>";
                return false;
            }
        }

        // Retourne un booléen (true ou false) permettant de savoir si
        // un utilisateur est connecté ou non
        public function isConnected()
        {
            if ($this->logged === true) {
                $_SESSION['message'] = "Status " . $this->login . ": connecté<br>";
                return $this->logged;
            } else {

                $_SESSION['message'] = "Status " . $this->login . ": déconnecté<br>";
                return $this->logged;
            }
        }

        // retourne l'id de l'utilisateur
        public function getId()
        {
            return $this->id;
        }


        //Retourne le login de l’utilisateur
        public function getLogin()
        {
            return $this->login;
        }


        // Retourne le prenom de l’utilisateur
        public function getFirstname()
        {
            return $this->prenom;
        }
        // Retourne le nom de l’utilisateur
        public function getLastname()
        {
            return $this->nom;
        }

        //Retourne un tableau contenant l’ensemble des informations de
        // l’utilisateur
        public function getAllInfos()
        {
            $allInfos = [
                $this->getId(),
                $this->getLogin(),
                $this->getFirstname(),
                $this->getLastname(),
                $this->isConnected(),
            ];
            return $allInfos;
        }

        public static function logged($ret)
        {
            $user = new self();

            $user->id = $ret['id'];
            $user->login = $ret['login'];
            $user->prenom = $ret['prenom'];
            $user->nom = $ret['nom'];
            $user->logged = true;

            return $user;
            
        
        }

        public function admin() {
            $admin = $this->dbco->prepare('SELECT * FROM utilisateurs');
            $admin->execute();
            $display = $admin->fetchAll(PDO::FETCH_ASSOC);
            return $display;
        }
}
