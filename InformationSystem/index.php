<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./vendor/bootstrap.min.css">
    <title>Information System</title>
</head>
<body>
    <?php
    include './insertModal.php';
    ?>
    
    <div class="container-section"> 
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Launch demo modal
  </button>
        <table id="information-table" class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $connection = mysqli_connect("localhost", "root", "", "informationSystem");
                $query = "SELECT * FROM userinfo";
                $result = mysqli_query ($connection, $query);

                if (mysqli_num_rows($result) > 0)
                    {
                        foreach($result as $data)
                            {
                                ?>
                                    <tr>
                                        <td><?php echo $data['id']?></td>
                                        <td><?php echo $data['Name']?></td>
                                        <td><?php echo $data['Email']?></td>
                                        <td><?php echo $data['Phone']?></td>
                                        <td><?php echo $data['Address']?></td>
                                        <td>
                                            <button id="btnDelete" value="<?php echo $data['id']?>" 
                                                class ="btn btn-danger">
                                            <i class = "fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                    </tr>
                                <?php
                            }
                    }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>