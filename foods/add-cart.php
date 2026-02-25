<?php require_once __DIR__ . "/../lib/app.php"; ?>
<?php require_once __DIR__ . "/../config/config.php"; ?>
<?php require_once __DIR__ . "/../includes/header.php"; ?>
<?php
$app= new App();
if(isset($_GET['id'])){
    $id= $_GET['id'];
$query ="select * from foods where id='$id'";
$one=$app->selectOne($query);
}


if(isset ($_POST['submit'])){
    $item_id = $_POST['item_id'];
    $name = $_POST['name'];
    $image = $_POST['image'];
    $price = $_POST['price'];
    $user = $_SESSION['user_id'];

    $query = "INSERT INTO cart (item_id, nom, image, price, users_id) VALUES (:item_id, :name, :image, :price, :users_id)";

    $arr = [
        ':item_id' => $item_id,
        ':name' => $name,
        ':image' => $image,
        ':price' => $price,
        ':users_id' => $user
    ];
    $path = "cart.php";
    $app->insert($query , $arr , $path);
 }
?>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown"><?php echo $one->nom?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Cart</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->


        <!-- Service Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-md-6">
                        <div class="row g-3">
                            <div class="col-12 text-start">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="../img/<?php echo $one->image ?>" alt="">
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h1 class="mb-4">Check Wings</h1>
                        <p>
                            <?php echo $one->description?>
                        </p>
                        <div class="row g-4 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h3><?php echo $one->price?></h3>                                   
                                </div>
                            </div>
                        </div>  
                        <form method="POST" action="add-cart.php?id=<?php echo $one->id; ?>">
                         <input type="text" name ="item_id" value="<?php echo $one->id; ?>" hidden>
                         <input type="text" name ="name" value="<?php echo $one->nom; ?>" hidden>
                         <input type="text" name ="image" value="<?php echo $one->image; ?>" hidden>
                         <input type="text" name ="price" value="<?php echo $one->price; ?>" hidden>
                         <button type="submit" name="submit" class="btn btn-primary py-3 px-5 mt-2">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
     