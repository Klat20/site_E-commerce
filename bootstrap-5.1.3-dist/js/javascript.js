 if(btn1 == document.getElementById('btn1')) 
 { 
    btn1.onclick = function()
    {
      p1.style.color = "grey";
      div1.style.background = "yellow";
      
    }
  }
    else if (btn2 == document.getElementById('btn2')){ 
     
      btn2.onclick = function()
    {
      p2.style.color = "blue";
      div2.style.background = "red";
    }
  }
    else
      btn3 = document.getElementById('btn3');
    btn3.onclick = function()
    { 
      div2.style.background ="blue";
      div1.style.background = "blue";
      div2.style.boxShadow = "10px 10px 10px  red";
      div1.style.boxShadow = "10px 10px 10px red";
      p1.style.color = "black";
      p2.style.color = "black";
    }