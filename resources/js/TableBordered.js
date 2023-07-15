let data;
let Paradata;
let ShowTimer;
window.onload = function(e)
{
 fetch("/public/Frame_Config.js")
     .then((response) => response.json())
     .then(function (datajson) {
         data = datajson;
         MainFrame(data)
         SetHeader(data)
         SetMyTable(data)
         SetFooter(data)
         setInterval(myTimer, 500);

     })
ShowTimer = setInterval(ShowDataTimer, 100);
};



//=====================================BODY==============================================


function MainFrame(data){
  document.getElementById("idiv").style.height = data["FRAME_HEIGHT"];
  document.getElementById("idiv").style.width = data["FRAME_WIDTH"];
  document.getElementById("idiv").style.left = data["FRAME_POS_X"];
  document.getElementById("idiv").style.top = data["FRAME_POS_Y"];
  document.getElementById("idiv").style.border = "3px solid #73AD21";
  document.getElementById("idiv").style.position = "relative";
  document.getElementById("idiv").style.backgroundSize="contain"

  if(data["FRAMEBODY"][0]["DISPLAY"]=="OFF"){
    document.getElementById("idiv").style.backgroundImage = `url(${data['FRAMEBODY'][0]['URL']})`;
  }
  else {
      document.getElementById("idiv").style.backgroundColor = data['FRAMEBODY'][0]['BGCOLOR'];
  }


}




//=====================================HEADER==============================================


function  SetHeader(data){
var header=data["FRAME_HEADER"]
document.getElementById("nav1").style.backgroundColor=header[0]["COLOR"];
document.getElementById("img").style.width="70px";
document.getElementById("nav1").style.height="26px";
document.getElementById("nav1").style.backgroundColor=header[0]["COLOR"];
document.getElementById("nav1").style.position = "relative";
document.getElementById("nav1").style.width="100%";
document.getElementById("nav1").style.left = header[0]["HEADER_POS_X"];
document.getElementById("nav1").style.top = header[0]["HEADER_POS_X" ];
document.getElementById("heading").style.color=header[0]["NAME"]["COLOR"];
document.getElementById("heading").style.fontSize=header[0]["NAME"]["SIZE"];
document.getElementById("heading").style.textShadow= "2px 2px 2px black";
document.getElementById("heading").style.left= header[0]["NAME"]["FRAME_POS_X"];
document.getElementById("heading").style.top= header[0]["NAME"]["FRAME_POS_Y"];
document.getElementById("heading").style.position="relative";

if(header[0]["SHADOW"]=="true"){
  document.getElementById("img").style.filter= "drop-shadow(5px 5px 5px #222)";
}

function refreshTime() {
  var datetime = new Date().toLocaleTimeString('en-US', {
    hour12: false,  hour:'numeric',minute: 'numeric'
  });
  var date=new Date().toDateString();
  function time(){
    if(header[0]["DATE"]=="true"){
      document.getElementById("date").textContent = date;
      document.getElementById("date").style.fontSize="9px";}
}setTimeout(time,1700);
  if(header[0]["TIME"]=="true"){
    document.getElementById("date").textContent = datetime;

  }

}setInterval(refreshTime, 3000);

document.getElementById("div1").style.position="absolute";
document.getElementById("div1").style.marginTop="-19px";
document.getElementById("div1").style.right="5px";
document.getElementById("date").style.fontSize="9px";
document.getElementById("date").style.color="white";
document.getElementById("date").style.padding="1px";
document.getElementById("date").style.textAlign="center"
document.getElementById("date").style.textShadow="2px 2px 2px black";
document.getElementById("date").style.fontFamily="sans-serif";



}






//=====================================CONTAINER==============================================


function SetMyTable(data)
{
  tableInfo = data["TABLE"];
  tRows = tableInfo["T_ROWS"];
  tCols = tableInfo["T_COLS"];

  var T_RECORDS = tableInfo["T_RECORDS"]

  var TableInfo = `<table id="t1"  class="table-bordered table">`;

  TableInfo += "<tr style='position: sticky; top:0;'>";
  for(var col = 0 ; col < tCols; col++)
  {
    TableInfo += "<th id= TH" + col +" >" + col + "</th>";
  }

  TableInfo += "</tr>";

  for(var row = 0 ; row < tRows; row++)
  {
    TableInfo += "<tr >";
    for(var col = 0 ; col < tCols; col++)
    {
      TableInfo += "<td id= " + row +"_" + col +" style='font-size: 10px;  padding:0px; '>" + row +"_"+ col + "</td>";
    }
    TableInfo += "</tr>";
  }

  TableInfo += "</table>";
  document.getElementById("Container").innerHTML = TableInfo;

  var T_HEADER = tableInfo["T_HEADER"];

  for(var col = 0 ; col < T_HEADER.length; col++)
  {

    if( col >= data.TABLE.T_COLS)
     {
       break;
     }
    var Cell = "TH" + col;

    var head = T_HEADER[col];
    document.getElementById(Cell).style.color = head["COLOR"];
    document.getElementById(Cell).style.backgroundColor = tableInfo["BGCOLOR"];
    document.getElementById(Cell).innerHTML = head["NAME"];
    document.getElementById(Cell).style.padding = "1px";
    document.getElementById(Cell).style.fontSize = head["SIZE"];
    document.getElementById("t1").style.textShadow= "2px 2px 2px  black";
    document.getElementById("t1").style.width = "100%";
    document.getElementById("t1").style.fontFamily=tableInfo["FONT"];
    document.getElementById("t1").style.textAlign = "center";
    document.getElementById("t1").style.position="relative";
    document.getElementById("t1").style.tableLayout="fixed";
    document.getElementById("t1").style.color=head["COLOR"];
    document.getElementById("t1").style.border=tableInfo["TABLECOLOR"];
    if(tableInfo["SHADOW"]=="true"){
      document.getElementById("t1").style.filter= "drop-shadow(0px 5px 5px #222)";
    }

  }
}



//=====================================FOOTER==============================================


function SetFooter(data){

var footer=data["FRAME_FOOTER"][0]
document.getElementById("Footer").style.bottom= 0;
document.getElementById("Footer").style.position="absolute";
document.getElementById("Footer").style.height="fixed";
document.getElementById("Footer").style.width="100%";
if(footer["MARQUEE"][0]["START"]=="true"){
    document.getElementById("Footer").innerHTML = `<marquee id='MQ' scrollamount = ${footer['SCROLLAMT']}> ${footer['NAME']}  </marquee>`
    document.getElementById("MQ").style.filter= "drop-shadow(5px 5px 5px #222)"
    document.getElementById("MQ").style.fontSize=footer['SIZE'];
}
if(footer["MARQUEE"][0]["START"]=="false"){
document.getElementById("Footer").innerHTML ="<p>VertAxis</p>"
document.getElementById("Footer").style.fontSize=footer['SIZE'];

}
if(footer["SHADOW"]=="true"){
  document.getElementById("Footer").style.textShadow="2px 2px 2px  black";
}
if (footer["MARQUEE"][0]["BLINK"]=="true") {
  document.getElementById("Footer").style.animation="blinker .75s linear infinite";
}
document.getElementById("Footer").style.color=footer["COLOR"];
}




//=====================================LOGIC==============================================


function myTimer() {
  const d = new Date();
  var DATA_BINDING = data["DATA_BINDING"];
  fetch(DATA_BINDING["SERVICE_DATA_URL"])
      .then((response) => response.json())
      .then(function (datajson) {
          Paradata = datajson;
      })
}
function ShowDataTimer(){
  ShowData();
}


var RowIndex = 0;
function ShowData()
{
 if(Paradata == undefined)
 {
   return;
 }
 clearTimeout(ShowTimer);
 ShowTimer = setTimeout(ShowDataTimer, 1000 * data.DATA_BINDING.REFRESH_INTERVAL);
  var DataIsFinish = 0;
  tableInfo = data["TABLE"];
  var Rows =  Paradata["Data"]["ROWS"];
  for(var i = 0; i < data.TABLE.T_ROWS;i++)
  {
     RowIndex++;
     if( RowIndex <= Rows.length)
     {
          var Cols = Rows[RowIndex - 1]["COLS"];
          for(j = 0; j < Cols.length;j++)
          {
             if( j >= data.TABLE.T_COLS)
              {
                break;
              }
             var TID = i + "_" + j ;
             if(Cols[j]["SYMBOLS"][0]["DISPLAY"]==1){
               document.getElementById(TID).innerHTML = Cols[j]["NAME"] + "<sup>"+Cols[j]["SYMBOLS"][0]["DEGREE_CELCIUS"]+"</sup>";
             }
             else if(Cols[j]["SYMBOLS"][0]["DISPLAY"]==2) {
               document.getElementById(TID).innerHTML = Cols[j]["NAME"]+ "<sup>"+ Cols[j]["SYMBOLS"][0]["DEGREE_FAHRENHEIT"]+"</sup>";
             }
             else {
               document.getElementById(TID).innerHTML = Cols[j]["NAME"]
             }
             document.getElementById(TID).style.fontSize = tableInfo["SIZE"];
             if(Cols[j]["INDEX"]==1){
               if(Cols[j]["NAME"] > 5.2){
                document.getElementById(TID).style.backgroundColor = "red";
              }
              else {
                  document.getElementById(TID).style.backgroundColor = "green";
              }
             }
             else{
                document.getElementById(TID).style.backgroundColor = "transparent";
             }
             if(Cols[j]["EFFECT"]==true ){
                document.getElementById(TID).style.animation="blinker .75s linear infinite";
             }
             else {
               document.getElementById(TID).style.animation="none";
             }
             document.getElementById(TID).style.fontSize = Cols[j]["FONTSIZE"];

          }
      }
      else
      {
        DataIsFinish = true;
        for(j = 0; j < data.TABLE.T_COLS;j++)
        {
          var TID = i + "_" + j ;
          document.getElementById(TID).innerHTML = "--";
          document.getElementById(TID).style.backgroundColor ="transparent ";
        }
      }
  }
  if(DataIsFinish == true)
  {
    RowIndex = 0;
  }
}

/*
function changePage(url){
  return () => {
    window.open(url, "_self");
  }
}
function changePageAfter(second) {
  return (url) => {
    setTimeout(changePage(url), second*1000);
  }
}
var changePageAfter5sec = changePageAfter(6);
changePageAfter5sec("./try.html")
*/
