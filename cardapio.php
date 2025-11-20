<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="cardapio.css" type="text/css"> 
</head>
   <h2>Cadastro realizado com sucesso!</h2>
<a href="index.php">Voltar</a>


   <header>
  <h1 class="titulo">Cardápio</h1>
</header>

    <div class="cardapio">

        <div class="item-box">
          
            <img src="cafe.jpg" class="item-img">
            

            <p class="item-nome"></p>café</p>
            
         
            <p class="preco"></p>$ 10,00</p>

   
            <input type="checkbox" class="item" value="10">
        </div>

  
        <div class="item-box">
            <img src="cha-gelado.jpg" class="item-img">
            <p class="item-nome"></p> chá gelado </p>
            <p class="preco"></p>R$ 5,00</p>
            <input type="checkbox" class="item" value="5">
        </div>

    
        <div class="item-box">
            <img src="pao.jpg" class="item-img">
            <p class="item-nome"></p>pão de queijo</p>
            <p class="preco"></p>R$ 7,00</p>
            <input type="checkbox" class="item" value="7">
        </div>

        
        <div class="item-box">
            <img src="torta.jpg" class="item-img">
            <p class="item-nome"></p>torta de frango</p>
            <p class="preco"></p>R$ 15,00</p>
            <input type="checkbox" class="item" value="3">
        </div>

    </div>

    <br>

    
    <button onclick="calcularTotal()">Calcular Total</button>

    
    <h2>Total: R$ <span id="resultado">0,00</span></h2>

    
    <script src="comta.js"></script>
</body>
</html>
 

