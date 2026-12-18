<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>checkoutpage</title>
    <script>
        $(document).ready(function(){
            // alert("ok");
            const urlParams=new URLSearchParams(window.location.search);
            const pn=urlParams.get('pn').split(',');   //variable pn get from other page id //split jqiery bultin method. it return array type value.
            // alert(pn);
            const pic=urlParams.get('pic').split(',');
            const price=urlParams.get('prr').split(',');
            var tab="";
            for(var i=0;i<pn.length;i++)
            {
                tab=tab+"<tr><td>"+(i+1)+"</td><td>"+pn[i]+"</td><td><img src="+pic[i]+" height='100px' width='100px'/></td><td><span id='p"+(i+1)+"'>"+price[i]+"</span></td><td><select id=qu"+(i+1)+" onclick='quant(this)'><option>Select Quantity</option><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option></select></td><td><span id='totalp"+(i+1)+"'>0</span></td></tr>";
            }
            $("tbody").append(tab);

            function quant(x)
            {
                var n=x.id;
                n=n.substr(n.indexOf(('u')+1)) ;
                var pr=document.getElementById('p'+n).innerText;
                var pn=x.value;
                var total=pr*pn;
                document.getElementById("totalp"+n).innerText=total;
            }
        })
    </script>
    <style>
        .form{
            height:500px;
            background:#359b9b;
        }
    </style>
</head>
<body>
   <h2 class="text-center" style="color:teal;">Your product list given as following as</h2> 
   <hr/>
<table class="table table-striped table-bordered">
    <thead>
    <tr>
        <th>Sr.No</th>
        <th>Product Name</th>
        <th>Product Picture</th>
        <th>product Price</th>
        <th>Quantity</th>
        <th>Total</th>
    </tr>
    </thead>
    <tbody></tbody>
</table>

<div class="container">

    <div class="row">
        <div class="col-lg-4"></div>
        <div class="col-lg-4 form p-5 text-light">
            <form action="" method="post">
                User Name<br>
                <input type="text" class="form-control"><br>
                Mobile Number<br>
                <input type="text" class="form-control"><br>
                Email Address<br>
                <input type="email" class="form-control"><br>
                Address<br>
                <textarea name="" id="" class="form-control"></textarea><br><br>
                <button class="btn btn-success">Submit</button>
            </form>
        </div>
        <div class="col-lg-4"></div>
    </div>
</div>
</body>
</html>


