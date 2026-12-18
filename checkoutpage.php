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
            const pn=urlParams.get('pn').split(',');   //variable pn get from other page id //split jqiery bult-in method. it return array type value.
            // alert(pn);
            const pic=urlParams.get('pic').split(',');
            const price=urlParams.get('prr').split(',');
            var tab="";
            for(var i=0;i<pn.length;i++)
            {
                tab=tab+"<tr><td>"+(i+1)+"</td><td class='pn'>"+pn[i]+"</td><td><img src="+pic[i]+" height='100px' width='100px'/></td><td class='prc' id='p"+(i+1)+"'>"+price[i]+"</td><td><input type='number' class='bb' id='tp"+(i+1)+"'></td><td><input type='number' value='0' class='aa' id='tt"+(i+1)+"'></td></tr>";
            }
            tab=tab+"<tr><td colspan='5'><b>Grand Total</b></td><td id='gt'>0</td></tr>";
            $("tbody").append(tab);
        })
    </script>

    <script>
        $(document).ready(function(){
            //var y=0;
            $("#tab td").keyup(function(){
            var x = $(this).closest("td").find("input").attr("id");
                // alert(x);
            var n=x.substring(x.lastIndexOf('p')+1);
            // alert(n);
            var pp=$("#p"+n).text();
            var tprice=$("#tp"+n).val();
            var total=pp*tprice;
        // alert(total);
            $("#tt"+n).val(total);
            //grand
        var sum=0,txttotal="";
        $("#tab").find('tbody tr td .aa').each(function(i){
            var fieldset=parseInt($(this).val());
            txttotal=txttotal+fieldset+","; //for total price by ceperated (,)
            sum=sum+fieldset;
            alert(txttotal);

            $("#gt").text(sum);
            //for form total grand
            $("#gtotal").val(sum);
            $("#total").val(txttotal);
        })  ;  
        //find qty
        var qq="";
        $("#tab").find('tbody tr td .bb').each(function(i){
            var fieldset=parseInt($(this).val());
            qq=qq+fieldset+",";
            $("#qty").val(qq);
        });
        //get product name
        var puser="";
        $("#tab").find("tr .pn").each(function(i){
            var fieldset=$(this).text();
            puser=puser+fieldset+",";
            $("#pname").val(puser);
        });
        //get single product price
        var spp="";
        $("#tab").find("tr .prc").each(function(i){
            var fieldset=$(this).html();
            spp=spp+fieldset+",";
            $("#price").val(spp);
        })

            });
        });
    </script>
    <style>
        .form{
            height:500px;
            border:10px groove #acd6d6;
            border-radius:4px;
        }
    </style>
</head>
<body>
   <h2 class="text-center" style="color:teal;">Your product list given as following as</h2> 
   <hr/>
<table id="tab" class="table table-striped table-bordered">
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
        <div class="col-lg-4 form p-5">
            <form action="code/insertOrder.php" method="post">
            <input type="hidden" name="pname" id="pname">
            <input type="hidden" name="price" id="price">
            <input type="hidden" name="total" id="total">
            <input type="hidden" name="qty" id="qty">
            <input type="hidden" name="gtotal" id="gtotal">
                User Name<br>
                <input type="text" name="name" class="form-control"><br>
                Mobile Number<br>
                <input type="text" name="mobile" class="form-control"><br>
                Email Address<br>
                <input type="email" name="email" class="form-control"><br>
                Address<br>
                <textarea name="addr" id="" class="form-control"></textarea><br><br>
                <button class="btn btn-success">Confirm Order</button>
                
            </form>
        </div>
        <div class="col-lg-4"></div>
    </div>
</div>
</body>
</html>


