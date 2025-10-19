<?php
include("./connect.php");
if(isset($_POST['getPcode'])){
    $id = $_POST['getPcode'];

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT DCode, DName_kh FROM district WHERE PCode = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $outPut = '<option selected>សូមជ្រើសរើសស្រុក</option>';
    while($row = $result->fetch_assoc()){
        $outPut .= "<option value='" . $row['DCode'] . "'>" . $row['DName_kh'] . "</option>";
    }

    echo $outPut;
    $stmt->close();
}

if(isset($_POST['getDcode'])){
    $id = $_POST['getDcode'];

    $stmt = $conn->prepare("SELECT CCode, CName_kh FROM commune WHERE DCode = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $outPut = '<option selected>សូមជ្រើសរើសឃុំ</option>';
    while($row = $result->fetch_assoc()){
        $outPut .= "<option value='" . $row['CCode'] . "'>" . $row['CName_kh'] . "</option>";
    }
    
    echo $outPut;
    $stmt->close();
}


if(isset($_POST['getVcode'])){
    $id = $_POST['getVcode'];

    $stmt = $conn->prepare("SELECT VCode, VName_kh FROM village WHERE CCode = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    $outPut = '<option selected>សូមជ្រើសរើសភូមិ</option>';
    while($row = $result->fetch_assoc()){
        $outPut .= "<option value='" . $row['VCode'] . "'>" . $row['VName_kh'] . "</option>";
    }
    
    echo $outPut;
    $stmt->close();
}

// $conn->close();


//============================>

// Save Customer
if (isset($_POST['action']) && $_POST['action'] == 'saveCustomer') {
    $name     = $_POST['name'];
    $gender   = $_POST['gender'];
    $phone    = $_POST['phone'];
    $province = $_POST['province'];
    $district = $_POST['district'];
    $commune  = $_POST['commune'];
    $village  = $_POST['village'];
    $createdBy = '1'; // Hardcoded or from session

    $stmt = $conn->prepare("INSERT INTO customers (name, gender, phone, province, district, commune, village, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $gender, $phone, $province, $district, $commune, $village, $createdBy);

    if ($stmt->execute()) {
        echo "Customer saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

//===========================================================>

if (isset($_POST['getCustomer'])) {
    $sql = "
        SELECT 
            u.id, u.name, u.gender, u.phone,
            p.PROVINCE_KH AS province,
            d.DName_kh AS district,
            cm.CName_kh AS commune,
            v.VName_kh AS village
        FROM customers u
        INNER JOIN province p ON u.province = p.PROCODE
        INNER JOIN district d ON u.district = d.DCode
        INNER JOIN commune cm ON u.commune = cm.CCode
        INNER JOIN village v ON u.village = v.VCode
    ";

    $result = $conn->query($sql);
    $i = 1;
    $output = "";

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $output .= "
                <tr>
                    <td>" . $i++ . "</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['gender']) . "</td>
                    <td>" . htmlspecialchars($row['phone']) . "</td>
                    <td>" . htmlspecialchars($row['province']) . "</td>
                    <td>" . htmlspecialchars($row['district']) . "</td>
                    <td>" . htmlspecialchars($row['commune']) . "</td>
                    <td>" . htmlspecialchars($row['village']) . "</td>
                    <td>
                        <button 
                            type='button' 
                            class='btn btn-primary edit-btn'
                            data-id='" . $row['id'] . "'
                            data-bs-toggle='modal' 
                            data-bs-target='#exampleModalCenter'>
                            កែប្រែ
                        </button>
                        <button 
                            type='button' 
                            class='btn btn-danger delete-btn'
                            data-id='" . $row['id'] . "'>
                            លុប
                        </button> 
                    </td>
                </tr>
            ";
        }
    } else {
        $output .= "<tr><td colspan='9'>No data found.</td></tr>";
    }

    echo $output;
    $conn->close();
}



///=======================>

