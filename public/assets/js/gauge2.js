var value = 32;
var heading = "NOX";

document.getElementById("msg").innerHTML = heading;
var i = 0;

if (value < 50) {
    var val = value - 90;
 
    document.getElementById("bar").style.transform = `rotate(${val}deg)`;
    document.getElementById("needle").style.transform = `rotate(${val}deg)`;

    document.getElementById("meter").innerHTML = value;
	
} else if (value > 50) {
    var val = value - 10;
   
    document.getElementById("bar").style.transform = `rotate(${val}deg)`;
    document.getElementById("needle").style.transform = `rotate(${val}deg)`;
    document.getElementById("meter").innerHTML = value;
} else {
    
    document.getElementById("bar").style.backgroundColor = "rgb(215, 65, 6)";
    document.getElementById("bar").style.transform = `rotate(${val}deg)`;
    document.getElementById("needle").style.transform = `rotate(${val}deg)`;
    document.getElementById("meter").innerHTML = value;
}
