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
            $errors = [];
            $success = '';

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

                if (empty($name)){
                    $errors['name'] = "Name Is Requerd" ;
                }

                if (empty($phone)){
                    $errors['phone'] = "Phone Number Is Requerd" ;
                }

                if ( empty( $email)) {
                    $errors['email'] = "Email is Requerd";
                } elseif ( !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = "Invalide Email Formate";
                }

                if ( empty($errors) && !empty($name) && !empty($phone) && !empty($email)) {
                    $success = "New Employee Added Successfully!";
                }
            }


        ?>

        <div class="form-fill container">

            
            <div>

                <div class="success">
                    <?php if( isset($success)): ?>

                    <p style="color: green;"> <?php echo $success ?> </p>

                <?php endif; ?>
                </div>

                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="f-box">

                    <label for="username">Username</label>

                    <input type="text" id="name" name="name" value="<?php echo $name;?>" readdir>

                </div>

                <?php if (isset($errors['name'])): ?>
                    
                    <p style="color:red; margin-top: -16px; margin-bottom:16px" ><?php echo $errors['name'];?></p>

                <?php endif; ?>

                <div class="f-box">

                    <label for="Phone">Phone Number</label>

                    <input type="tel" name="phone" value="<?php echo $phone;?>" readdir>

                </div>

                <?php if (isset($errors['phone'])): ?>
                    
                    <p style="color:red; margin-top: -16px; margin-bottom:16px" ><?php echo $errors['phone']; ?></p>

                <?php endif; ?>


                <div class="f-box">

                    <label for="Email">Email</label>
                    <input type="email" name="email" value="<?php echo $email;?>" readdir>

                </div>

                <?php if (isset($errors['email'])): ?>
                    
                    <p style="color:red; margin-top: -16px; margin-bottom:16px" ><?php echo $errors['email'];?></p>

                <?php endif; ?>
                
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