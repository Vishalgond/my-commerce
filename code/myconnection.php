<?php
class DBManager
{
    public function InsertUpdateDelete($command)
    {
        //database connection
        define("DB_HOST","localhost:3307");
        define("DB_USER","root");
        define("DB_PASSWORD","");
        define("DB_DATABASE","edb");
        $con=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE);
        if($con==true)
        {
            $res=mysqli_query($con,$command);
            if($res==true)
            return true;
            else
                return false;
        } 
        else{
            mysqli_error($con);
        }
    }
}
?>