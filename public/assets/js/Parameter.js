let data;
let Paradata;
let DataTime;
let ShowTimer;
window.onload = function (e) {
  fetch("./Frame_Config.json")
    .then((response) => response.json())
    .then(function (datajson) {
      data = datajson;
      MainFrame(data)
      SetHeader(data)
      SetMyTable(data)
      myTimer();

      DataTime=setInterval(myTimer, 500);

    })
  ShowTimer = setInterval(ShowDataTimer, 100);
};



//=====================================BODY==============================================


function MainFrame(data) {
  document.getElementById("idiv").style.height = data["FRAME_HEIGHT"];
  document.getElementById("idiv").style.width = data["FRAME_WIDTH"];
  document.getElementById("idiv").style.left = data["FRAME_POS_X"];
  document.getElementById("idiv").style.top = data["FRAME_POS_Y"];
  document.getElementById("idiv").style.border = "0px solid #73AD21";
  document.getElementById("idiv").style.position = "relative";
  document.getElementById("idiv").style.backgroundSize = "contain"

  if (data["FRAMEBODY"][0]["DISPLAY"] != "OFF") {
    document.getElementById("idiv").style.backgroundImage = `url(${data['FRAMEBODY'][0]['URL']})`;
  }
  else {
    document.getElementById("idiv").style.backgroundColor = data['FRAMEBODY'][0]['BGCOLOR'];
  }
}






//=====================================HEADER==============================================


function SetHeader(data) {
  var header = data["FRAME_HEADER"]
  document.getElementById("nav1").style.backgroundColor = header[0]["COLOR"];
  document.getElementById("nav1").style.height = "35px";
  document.getElementById("nav1").style.backgroundColor = header[0]["COLOR"];
  document.getElementById("nav1").style.position = "relative";
  document.getElementById("nav1").style.width = "100%";
  document.getElementById("nav1").style.left = header[0]["HEADER_POS_X"];
  document.getElementById("nav1").style.top = header[0]["HEADER_POS_X"];

  document.getElementById("heading").style.color = header[0]["NAME"]["COLOR"];
  document.getElementById("heading").style.fontSize = header[0]["NAME"]["SIZE"];
  document.getElementById("heading").style.textShadow = "2px 2px 2px black";
  document.getElementById("heading").style.left = header[0]["NAME"]["FRAME_POS_X"];
  document.getElementById("heading").style.top = header[0]["NAME"]["FRAME_POS_Y"];
  document.getElementById("heading").style.position = "relative";
  document.getElementById("heading").innerHTML = "";

  // if (header[0]["SHADOW"] == "true") {
  //   document.getElementById("img").style.filter = "drop-shadow(5px 5px 5px #222)";
  // }


  var datetime = new Date().toLocaleTimeString('en-US', {
    hour12: false, hour: 'numeric', minute: 'numeric'
  });
  // var date = new Date().toDateString();

  const today = new Date();
  const yyyy = today.getFullYear();
  let mm = today.getMonth() + 1; // Months start at 0!
  let dd = today.getDate();

  if (dd < 10) dd = '0' + dd;
  if (mm < 10) mm = '0' + mm;

  const formattedToday = dd + '/' + mm + '/' + yyyy;

  // document.getElementById('DATE').value = formattedToday;




  if (header[0]["DATE"] == "true") {
    document.getElementById("date").textContent = formattedToday;
    
  }
  if (header[0]["TIME"] == "false") {
    document.getElementById("date").textContent = datetime;

  }
}



//=====================================CONTAINER==============================================


function SetMyTable(data) {
  tableInfo = data["TABLE"];
  tRows = tableInfo["T_ROWS"];
  tCols = tableInfo["T_COLS"];

  var T_RECORDS = tableInfo["T_RECORDS"]

  var TableInfo = `<table id="t1"  class="table-bordered table text-center ">`;

  // TableInfo += "<tr style='position: sticky; top:0;'>";
  // for (var col = 0; col < tCols; col++) {
  //   TableInfo += "<td id= TH" + col + " >" + col + "</td>";
  // }

  // TableInfo += "</tr>";

  for (var row = 0; row < tRows; row++) {
    TableInfo += "<tr style='position: sticky; top:0; bottom:0'; >";
    for (var col = 0; col < tCols; col++) {
      TableInfo += "<td id= " + row + "_" + col + " style='padding:0; margin-top:0; margin-bottom:-5; '>" + row + "_" + col + "</td>";
    }
    TableInfo += "</tr>";
  }

  TableInfo += "</table>";
  document.getElementById("Container").innerHTML = TableInfo;

  var T_HEADER = tableInfo["T_HEADER"];

  for (var col = 0; col < T_HEADER.length; col++) {

    if (col >= data.TABLE.T_COLS) {
      break;
    }
    var Cell = "TH" + col;

    var head = T_HEADER[col];

  }
  document.getElementById('t1').style.border = tableInfo['TABLECOLOR'];
}





//=====================================LOGIC==============================================


function myTimer() {
  const d = new Date();
  var DATA_BINDING = data["DATA_BINDING"];

  fetch(DATA_BINDING["SERVICE_DATA_URL"])
    .then((response) => response.json())
    .then(function (datajson) {
      Paradata = datajson;
      clearTimeout(DataTime);
      DataTime=setTimeout(myTimer,10);
    })
    .catch((error)=>{
      clearTimeout(DataTime);
      DataTime=setTimeout(myTimer,100);
    })
}
function ShowDataTimer() {
  ShowData();
}


var RowIndex = 0;
var ColIndex = 0;
function ShowData() {
  if (Paradata == undefined) {
    return;
  }
  clearTimeout(ShowTimer);
  ShowTimer = setTimeout(ShowDataTimer, 1000 * data.DATA_BINDING.REFRESH_INTERVAL);
  var DataIsFinish = 0;

  tableInfo = data["TABLE"];
  tablename = tableInfo['T_HEADER'];
  Rowinfo = tableInfo["T_ROWS"];
  var Rows = Paradata["Data"]["ROWS"];
  for (var i = 0; i < data.TABLE.T_ROWS; i++) {
    if (RowIndex <= Rows.length) {
      RowIndex++;

      for (j = 0; j < data.TABLE.T_COLS; j++) {
        if (j >= data.TABLE.T_COLS) {
          break;
        }
        if (ColIndex == Rows.length) {
          return;
        }
        var rows = Rows[ColIndex]["COLS"];

        var TID = i + "_" + j;
        var DID = i + "_" + j;
        document.getElementById(TID).innerHTML = "<span class='text-light p-0' style='position:relative; top:1px'> " + tablename[ColIndex]["NAME"] + "</span>" + "<br>" + "<span id='row" + DID + "' class='pt-1' style='position:relative;'>" + rows[0]["NAME"] + "</span>";
        ColIndex++

        document.getElementById(TID).style.fontSize = tableInfo["SIZE"];
        if (rows[0]["BLINK"] == true) {

          document.getElementById("row" + DID).style.animation = "blinker 2s linear infinite";
        }
        document.getElementById(DID).style.color = rows[0]["COLOR"];
      }
    }
    else {
      DataIsFinish = true;
      if (Rows.length % Rowinfo == 0) { break; }
      for (j = 0; j < data.TABLE.T_COLS; j++) {
        var TID = i + "_" + j;
        document.getElementById(TID).innerHTML = "--";
        document.getElementById(TID).style.backgroundColor = "transparent ";

      }
    }
  }
  var input = Paradata["Data"]["INPUT"];
//   document.getElementById("date").style.fontSize = "15px";
//   document.getElementById("date").style.color = "white";
//   document.getElementById("date").style.padding = "0px";
//   document.getElementById("date").style.textAlign = "center"
//   document.getElementById("date").style.textShadow = "2px 2px 2px black";
//   document.getElementById("date").style.fontFamily = "sans-serif";
//   document.getElementById("date").style.fontWeight = "bold";

//   document.getElementById("dateName").style.fontSize = "15px";
//   document.getElementById("dateName").style.color = "white";
//   document.getElementById("dateName").style.padding = "0px";
//   document.getElementById("dateName").style.textAlign = "center"
//   document.getElementById("dateName").style.textShadow = "2px 2px 2px black";
//   document.getElementById("dateName").style.fontWeight = "bold";
//   document.getElementById("dateName").style.fontFamily = "sans-serif";

//   document.getElementById("Heat").style.fontSize = "15px";
//   document.getElementById("Heat").style.color = "white";
//   document.getElementById("Heat").style.padding = "0px";
//   document.getElementById("Heat").style.textAlign = "center"
//   document.getElementById("Heat").style.textShadow = "2px 2px 2px black";
//   document.getElementById("Heat").style.fontFamily = "sans-serif";
//   document.getElementById("Heat").style.fontWeight = "bold";

//   document.getElementById("grade").style.marginTop = "-15px";
//   document.getElementById("grade").style.position = "relative";
//   document.getElementById("grade").style.fontSize = "15px";
//   document.getElementById("grade").style.color = "green";
//   document.getElementById("grade").style.textShadow = "2px 2px 2px black";
//   document.getElementById("grade").style.fontFamily = "sans-serif";
//   document.getElementById("grade").style.fontWeight = "bold";
//   document.getElementById("gradeNo").innerHTML = input["GRADENO"];

//   document.getElementById("sample").style.marginTop = "-15px";
//   document.getElementById("sample").style.position = "relative";
//   document.getElementById("sample").style.fontSize = "15px";
//   document.getElementById("sample").style.color = "green";
//   document.getElementById("sample").style.textShadow = "2px 2px 2px black";
//   document.getElementById("sample").style.fontFamily = "sans-serif";
//   document.getElementById("sample").style.fontWeight = "bold";
//   document.getElementById("sampleNo").innerHTML = input["SAMPLENO"];

//   document.getElementById("HeatNo").style.fontSize = "15px";
//   document.getElementById("HeatNo").style.color = "white";
//   document.getElementById("HeatNo").style.padding = "0px";
//   document.getElementById("HeatNo").style.textAlign = "center"
//   document.getElementById("HeatNo").style.textShadow = "2px 2px 2px black";
//   document.getElementById("HeatNo").style.fontFamily = "sans-serif";
//   document.getElementById("HeatNo").style.fontWeight = "bold";
//   document.getElementById("HeatNo").innerHTML = input["HEATNO"];

  if (DataIsFinish == true) {
    RowIndex = 0;
    ColIndex = 0;
  }
}
