<!doctype html>
<html lang="en">
    <head>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <title>
            flexible_forms
        </title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <main>
        <?php
            $name = $phone= $email = '';
            $employes = [];

            if( $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
                $name = htmlspecialchars($_POST['name']);
                $phone = htmlspecialchars($_POST['phone']);
                $email = htmlspecialchars($_POST['email']);
                
                if(session_status() == PHP_SESSION_NONE){
                    session_start();
                }

                if (!isset($_SESSION['employes'])){
                    $_SESSION['employes'] = [];
                }

                if (!empty($name) && !empty($phone) && !empty($email)) {
                    $newEmployee = [
                        'name' => $name,
                        'phone' => $phone,
                        'email' => $email
                ];

                    array_push($_SESSION['employes'], $newEmployee);

                }

                if (isset($_SESSION['employes'])){
                    $employes = $_SESSION['employes'];
                }
            }


        ?>

        <div class="form-fill container">
            <div>
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="f-box">

                    <label for="username">Username</label>

                    <input type="text" name="name">

                </div>
                <div class="f-box">

                    <label for="Phone">Phone Number</label>

                    <input type="tel" name="phone">

                </div>
                <div class="f-box">

                    <label for="Email">Email</label>
                    <input type="email" name="email">

                </div>
                
                <div class="btn d-flex j-right">
                    <button tupe="submit" name="submit" >submit</button>
                </div>
            </form>
            </div>
        </div>
        

        <div class="container">
            <div class="radius">
                <table>
                    
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        
                        <?php if (empty($employes)){
                            echo'
                            
                                <tr>
                                    <td>name</td>
                                    <td>phone</td>
                                    <td>email</td>
                                </tr>
                                <tr>
                                    <td>name</td>
                                    <td>phone</td>
                                    <td>email</td>
                                </tr>';

                            } else {

                                foreach ($employes as $mane) {
                                    echo '
                                    <tr>
                                        <td>'.$mane['name'].'</td>
                                        <td>'.$mane['phone'].'</td>
                                        <td>'.$mane['email'].'</td>
                                    </tr>';
                                }
                                
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
            
        </main>
    </body>
</html>