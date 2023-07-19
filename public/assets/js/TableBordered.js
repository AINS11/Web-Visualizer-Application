let data;
let Paradata;
let ShowTimer;
let DataTimout;

window.onload = function (e) {


  fetch("##Table##")
    .then((response) => response.json())
    .then(function (datajson) {
      data = datajson;
      MainFrame(data)
      SetHeader(data)
      SetMyTable(data)

      footerInfo=data["FRAME_FOOTER"][0];

      if(footerInfo["FOOT"]=="YES"){ 
        SetFooter(data)
      }

      myTimer();
      DataTimout=setInterval(myTimer, 500);

    })
  ShowTimer = setInterval(ShowDataTimer, 100);
};

//===============================BODY=========================================


function MainFrame(data) {
  document.getElementById("idiv").style.height = data["FRAME_HEIGHT"];
  document.getElementById("idiv").style.width = data["FRAME_WIDTH"];
  document.getElementById("idiv").style.left = data["FRAME_POS_X"];
  document.getElementById("idiv").style.top = data["FRAME_POS_Y"];
  document.getElementById("idiv").style.border = "0px solid #73AD21";
  document.getElementById("idiv").style.position = "relative";
  document.getElementById("idiv").style.backgroundSize = "cover"

    if(data['FRAMEBODY'][0]['URL']=="OFF"){
      document.getElementById("idiv").style.backgroundColor = data['FRAMEBODY'][0]['BGCOLOR'];
  }
  else {
    document.getElementById("idiv").style.backgroundImage = `url(${data['FRAMEBODY'][0]['URL']})`;
  }
}

//=====================================HEADER==============================================


function SetHeader(data) {
  var header = data["FRAME_HEADER"]
  document.getElementById("nav1").style.backgroundColor = "none";// header[0]["COLOR"];
  document.getElementById("nav1").style.height = "13%";
  document.getElementById("nav1").style.position = "relative";
  document.getElementById("nav1").style.width = "100%";
  document.getElementById("nav1").style.backgroundColor = header[0]["COLOR"];
  document.getElementById("nav1").style.left = header[0]["HEADER_POS_Y"];
  document.getElementById("nav1").style.top = header[0]["HEADER_POS_X"];

  document.getElementById("row1").style.position = "inherit";
  document.getElementById("row1").style.width = "100%";
  document.getElementById("row1").style.height = "100%";

  document.getElementById("img").style.position = "absolute";
  document.getElementById("img").style.width = "auto";
  document.getElementById("img").style.height = "80%";

  if(header[0]["SHADOW"]=="true"){
    document.getElementById("img").style.filter = "drop-shadow(1px 0px 0.5px black)";
    document.getElementById("heading").style.textShadow= "2px 2px 2px black";
  }

   document.getElementById("heading").innerHTML=header[0]["NAME"]["TITLE"];
   document.getElementById("heading").style.color=header[0]["NAME"]["COLOR"];
   document.getElementById("heading").style.fontSize=header[0]["NAME"]["SIZE"];
   document.getElementById("heading").style.left= header[0]["NAME"]["FRAME_POS_X"];
   document.getElementById("heading").style.top= header[0]["NAME"]["FRAME_POS_Y"];
   document.getElementById("heading").style.position="relative";
   document.getElementById("heading").style.top= "0%";
   document.getElementById("heading").style.textAlign= "center";
  
  function refreshTime() {
    var datetime = new Date().toLocaleTimeString('en-US', {
      hour12: false, hour: 'numeric', minute: 'numeric'
    });
    var date = new Date().toDateString();
    function time() {
      if (header[0]["DATE"] == "true") {
        document.getElementById("date").textContent = date;
        document.getElementById("date").style.fontSize = "9px";
      }
    } setTimeout(time, 1700);

    if (header[0]["SHADOW"] == "true") {
      document.getElementById("date").textContent = datetime;
    }
  } setInterval(refreshTime, 3000);

  document.getElementById("date").style.fontSize = "9px";
  document.getElementById("date").style.color = "white";
  document.getElementById("date").style.marginTop = "1px";
  document.getElementById("date").style.textAlign = "center"
  if(header[0]["Shadow"]=="true"){
  document.getElementById("date").style.textShadow = "2px 2px 2px black";
  }
  document.getElementById("date").style.fontFamily = "sans-serif";
}






//=====================================CONTAINER==============================================


function SetMyTable(data) {


  tableInfo = data["TABLE"];
  tRows = tableInfo["T_ROWS"];
  tCols = tableInfo["T_COLS"];


  var T_RECORDS = tableInfo["T_RECORDS"]

  var TableInfo = `<table id="t1"  >`;

if(tableInfo["HEAD"]=="YES"){
  TableInfo += "<tr style='position: sticky; top:0; height:15%'>";
  for (var col = 0; col < tCols; col++) {
    TableInfo += "<th id= TH" + col + " ></th>";
    
  }
  TableInfo += "</tr>";
}


  for (var row = 0; row < tRows; row++) {
    TableInfo += "<tr >";
    for (var col = 0; col < tCols; col++) {
      TableInfo += "<td id= " + row + "_" + col + " style='padding:0px; '></td>";
    }
    TableInfo += "</tr>";
  }

  TableInfo += "</table>";
  document.getElementById("Container").innerHTML = TableInfo;
  document.getElementById('t1').style.tableLayout = "fixed";
  document.getElementById('t1').style.width = "100%";
  document.getElementById('t1').style.height = "100%";
  document.getElementById("t1").style.textShadow = "2px 2px 2px  black";
  document.getElementById("t1").style.fontFamily=tableInfo["FONT"];
  document.getElementById("t1").style.color=tableInfo["TABLECOLOR"];
  document.getElementById("t1").style.textAlign = "center";
  document.getElementById("t1").style.position = "relative";
  document.getElementById('Container').style.height = "75%";
    

}



//=====================================FOOTER==============================================



function SetFooter(data) {


  var footer=data["FRAME_FOOTER"];
  if(footer[0]["MARQUEE"]["START"]=="true"){
    document.getElementById("Footer").innerHTML = `<marquee id='MQ'>${footer[0]["NAME"]}</marquee>`;
    document.getElementById("MQ").style.bottom = 0;
    document.getElementById("MQ").style.position = "absolute";
  }
  else{
    document.getElementById("Footer").innerHTML= `<span id='MQ'>${footer[0]["NAME"]}</span>`;
    document.getElementById("Footer").style.textAlign = "center";
 
  }
  document.getElementById("Footer").style.color = footer[0]["COLOR"];
  document.getElementById("Footer").style.textAlign=footer[0]['ALIGN'];
  document.getElementById("Footer").style.fontSize = footer[0]['SIZE'];
  document.getElementById("Footer").style.fontFamily = footer[0]['FONT'];
  document.getElementById("Footer").style.textShadow = "2px 2px 2px  black";
  document.getElementById("Footer").style.bottom = 0;
  document.getElementById("Footer").style.position = "absolute";
  document.getElementById("Footer").style.width = "100%";

  document.getElementById("MQ").style.filter = "drop-shadow(5px 5px 5px #222)";    
   
}



//=====================================LOGIC==============================================


function myTimer() {
  const d = new Date();
  var DATA_BINDING = data["DATA_BINDING"];
  fetch(DATA_BINDING["SERVICE_DATA_URL"])
    .then((response) => response.json())
    .then(function (datajson) {
      Paradata = datajson;
      clearTimeout(DataTimout);
      DataTimout=setTimeout(myTimer,data["DATA_BINDING"]["REFRESH_INTERVAL"]);
    })
    .catch((error) => {
      console.log(error);
      clearTimeout(DataTimout);
      DataTimout=setTimeout(myTimer,100);
    })
}
function ShowDataTimer() {
  ShowData();
}


function SetTableHead(HeadData) {
  var T_HEADER = HeadData[0]["COLS"];
  

  for (var col = 0; col < T_HEADER.length; col++) {

    if (col >= data.TABLE.T_COLS) {
      break;
    }
    var Cell = "TH" + col;

    var head = T_HEADER[col];

    if(head["NAME"]!=""){
      document.getElementById(Cell).innerHTML = head["NAME"];
      document.getElementById(Cell).style.fontSize = head["SIZE"];
      document.getElementById(Cell).style.color = head["COLOR"];
      document.getElementById(Cell).style.backgroundColor = head["BGCOLOR"];
    }
  }
}



var RowIndex = 0;
function ShowData() {
  if (Paradata == undefined) {
    return;
  }
  tableInfo = data["TABLE"];

  var RowsHead = Paradata["Data"]["ROWSHEAD"];
  if(tableInfo["HEAD"]=="YES"){
      
    SetTableHead(RowsHead);
  }
  // var Head = Paradata["Data"]["HEADING"];
  // var footer = Paradata["Data"]["FOOTER"];
 



  // SetHeading(Head);
  // SetFooter(footer)

  clearTimeout(ShowTimer);
  ShowTimer = setTimeout(ShowDataTimer, data.DATA_BINDING.DATA_FLIP);

  var DataIsFinish = 0;

  Rowinfo=tableInfo["T_ROWS"];
  var Rows = Paradata["Data"]["ROWS"];
  for (var i = 0; i < data.TABLE.T_ROWS; i++) {
    RowIndex++;
    if (RowIndex <= Rows.length) {
      var Cols = Rows[RowIndex - 1]["COLS"];
      for (j = 0; j < Cols.length; j++) {
        if (j >= data.TABLE.T_COLS) {
          break;
        }
        var TID = i + "_" + j;
        document.getElementById(TID).innerHTML = Cols[j]["NAME"];
        document.getElementById(TID).style.color = Cols[j]["COLOR"];
        document.getElementById(TID).style.fontSize = Cols[j]["FONTSIZE"];
        if (Cols[j]["EFFECT"] == true) {
          document.getElementById(TID).style.animation = "none";
        }
        else {

        }
        document.getElementById(TID).style.fontSize = tableInfo["SIZE"]; 
      }
    }
    else {
      DataIsFinish = true;
      if(Rows.length % Rowinfo==0){break;}
      for (j = 0; j < data.TABLE.T_COLS; j++) {
        var TID = i + "_" + j;
        document.getElementById(TID).innerHTML = "--";
        document.getElementById(TID).style.backgroundColor = "transparent ";
      }
    }
  }
  if (DataIsFinish == true) {
    RowIndex = 0;
  }
}