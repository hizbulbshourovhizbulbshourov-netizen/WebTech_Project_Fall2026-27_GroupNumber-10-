<?php
class mydb{

function openConn()
{
    return new mysqli("localhost","root","","foodexpress");
}

// $table / $column control file theke whitelist kore pathano hoy, user input na
function valueExists($conn,$table,$column,$value)
{
    $sql="SELECT id FROM $table WHERE $column=?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("s",$value);
    $stmt->execute();
    $stmt->store_result();
    $found=$stmt->num_rows>0;
    $stmt->close();
    return $found;
}

function insertAdmin($conn,$table,$fullname,$username,$email,$phone,$empid,
    $department,$joindate,$access,$permissions,$password,$filename)
{
    $sql="INSERT INTO $table (fullname,username,email,phone,empid,department,
    joindate,access_level,permissions,password,filename)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("sssssssssss",$fullname,$username,$email,$phone,$empid,
        $department,$joindate,$access,$permissions,$password,$filename);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

function insertCustomer($conn,$table,$fullname,$username,$email,$phone,
    $gender,$address,$payment,$password)
{
    $sql="INSERT INTO $table (fullname,username,email,phone,gender,address,
    payment_method,password) VALUES (?,?,?,?,?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("ssssssss",$fullname,$username,$email,$phone,$gender,
        $address,$payment,$password);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

function insertOwner($conn,$table,$ownername,$email,$phone,$nid,$restname,
    $cuisine,$services,$area,$opentime,$closetime,$minorder,$logo,$paymethod,$password)
{
    $sql="INSERT INTO $table (ownername,email,phone,nid,restaurant_name,cuisine,
    services,area,open_time,close_time,min_order,logo,payout_method,password)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("ssssssssssssss",$ownername,$email,$phone,$nid,$restname,
        $cuisine,$services,$area,$opentime,$closetime,$minorder,$logo,$paymethod,$password);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

function insertDeliveryMan($conn,$table,$fullname,$email,$phone,$dob,$gender,
    $nid,$photo,$vehicle,$plate,$license,$area,$shift,$experience,$emergency,$password)
{
    $sql="INSERT INTO $table (fullname,email,phone,dob,gender,nid,photo,vehicle,
    plate,license,area,shift,experience,emergency_contact,password)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("sssssssssssssss",$fullname,$email,$phone,$dob,$gender,
        $nid,$photo,$vehicle,$plate,$license,$area,$shift,$experience,$emergency,$password);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

// $withUsername true hole username othoba email, false hole shudhu email diye login
// login thik hole user er row (password chara) return kore, na hole false
function checkLogin($conn,$table,$login,$password,$withUsername)
{
    if($withUsername)
    {
        $stmt=$conn->prepare("SELECT * FROM $table WHERE username=? OR email=?");
        $stmt->bind_param("ss",$login,$login);
    }
    else
    {
        $stmt=$conn->prepare("SELECT * FROM $table WHERE email=?");
        $stmt->bind_param("s",$login);
    }
    $stmt->execute();
    $result=$stmt->get_result();

    if($result && $result->num_rows==1)
    {
        $row=$result->fetch_assoc();
        if(password_verify($password,$row["password"]))
        {
            unset($row["password"]);
            $stmt->close();
            return $row;
        }
    }
    $stmt->close();
    return false;
}

// ---------------- READ ----------------

// password kokhono view e pathano hoy na
function rowsOf($result)
{
    $rows=array();
    while($row=$result->fetch_assoc())
    {
        unset($row["password"]);
        $rows[]=$row;
    }
    return $rows;
}

function getAll($conn,$table)
{
    $result=$conn->query("SELECT * FROM $table ORDER BY id DESC");
    return $this->rowsOf($result);
}

// $columns = je column gulate khujbe, jemon ["fullname","email"]
function searchUsers($conn,$table,$columns,$keyword)
{
    $like="%".$keyword."%";
    $conditions=array();
    $values=array();
    foreach($columns as $column)
    {
        $conditions[]="$column LIKE ?";
        $values[]=$like;
    }
    $stmt=$conn->prepare("SELECT * FROM $table WHERE ".implode(" OR ",$conditions)." ORDER BY id DESC");
    $stmt->bind_param(str_repeat("s",count($values)),...$values);
    $stmt->execute();
    $rows=$this->rowsOf($stmt->get_result());
    $stmt->close();
    return $rows;
}

function getById($conn,$table,$id)
{
    $stmt=$conn->prepare("SELECT * FROM $table WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $rows=$this->rowsOf($stmt->get_result());
    $stmt->close();
    if(count($rows)==1)
    {
        return $rows[0];
    }
    return null;
}

function countAll($conn,$table)
{
    $result=$conn->query("SELECT COUNT(*) AS total FROM $table");
    $row=$result->fetch_assoc();
    return (int)$row["total"];
}

// nijer record bade onno kono record e ei value ache kina (update er somoy duplicate check)
function valueExistsExcept($conn,$table,$column,$value,$id)
{
    $stmt=$conn->prepare("SELECT id FROM $table WHERE $column=? AND id<>?");
    $stmt->bind_param("si",$value,$id);
    $stmt->execute();
    $stmt->store_result();
    $found=$stmt->num_rows>0;
    $stmt->close();
    return $found;
}

// ---------------- UPDATE ----------------

// $data = ["column"=>"value"], column er nam control file theke ashe, user input theke na
function updateUser($conn,$table,$id,$data)
{
    $sets=array();
    $values=array();
    foreach($data as $column=>$value)
    {
        $sets[]="$column=?";
        $values[]=$value;
    }
    $values[]=$id;
    $stmt=$conn->prepare("UPDATE $table SET ".implode(",",$sets)." WHERE id=?");
    $stmt->bind_param(str_repeat("s",count($data))."i",...$values);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

function changePassword($conn,$table,$id,$hashedPassword)
{
    $stmt=$conn->prepare("UPDATE $table SET password=? WHERE id=?");
    $stmt->bind_param("si",$hashedPassword,$id);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

// ---------------- DELETE ----------------

function deleteById($conn,$table,$id)
{
    $stmt=$conn->prepare("DELETE FROM $table WHERE id=?");
    $stmt->bind_param("i",$id);
    $result=$stmt->execute();
    $stmt->close();
    return $result;
}

function closeConn($conn)
{
    $conn->close();
}

}
?>
