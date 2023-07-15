let data;
let Paradata;
let DataTime;
let ShowTimer;
window.onload = function (e) {
  fetch("##Table##")
    .then((response) => response.json())
    .then(function (datajson) {
      data = datajson;
      MainFrame(data);
      SetHeader(data);
      SetMyTable(data);
      SetFooter(data);
      myTimer();

      DataTime = setInterval(
        myTimer,
        500
      );
    });
  ShowTimer = setInterval(ShowDataTimer, 100);
  var head = document.getElementsByTagName('HEAD')[0];
 
  // Create new link Element
  var link = document.createElement('link');

  link.rel = 'stylesheet';

  link.type = 'text/css';

  link.href = '../assets/css/style.css';

  head.appendChild(link);
};

//====================================BODY=======================================

function MainFrame(data) {
  document.getElementById("idiv").style.height = data["FRAME_HEIGHT"];
  document.getElementById("idiv").style.width = data["FRAME_WIDTH"];
  document.getElementById("idiv").style.left = data["FRAME_POS_X"];
  document.getElementById("idiv").style.top = data["FRAME_POS_Y"];
  document.getElementById("idiv").style.border = "2px solid #73AD21";
  document.getElementById("idiv").style.position = "relative";
  document.getElementById("idiv").style.backgroundSize = "cover";

  if (data["FRAMEBODY"][0]["DISPLAY"] != "OFF") {
    document.getElementById(
      "idiv"
    ).style.backgroundImage = `url(${data["FRAMEBODY"][0]["URL"]})`;
  } else {
    document.getElementById("idiv").style.backgroundColor=data["FRAMEBODY"][0]["BGCOLOR"];
  }
}

//=====================================HEADER==============================================

function SetHeader(data) {
  var header = data["FRAME_HEADER"];
  // document.getElementById("nav1").style.backgroundColor =header[0]["COLOR"];
  document.getElementById("nav1").style.height = "auto";
  document.getElementById("nav1").style.backgroundColor = header[0]["COLOR"];
  document.getElementById("nav1").style.position = "relative";
  document.getElementById("nav1").style.width = "100%";
  document.getElementById("nav1").style.left = header[0]["HEADER_POS_X"];
  document.getElementById("nav1").style.top = header[0]["HEADER_POS_Y"];

  document.getElementById("heading").style.color = header[0]["NAME"]["COLOR"];
  document.getElementById("heading").style.fontSize = header[0]["NAME"]["SIZE"];
  document.getElementById("heading").style.textShadow = "2px 2px 2px black";
  document.getElementById("heading").style.left =
    header[0]["NAME"]["FRAME_POS_X"];
  document.getElementById("heading").style.top =
    header[0]["NAME"]["FRAME_POS_Y"];
  document.getElementById("heading").style.position = "relative";
  document.getElementById("heading").style.textAlign = "center";
  document.getElementById("heading").innerHTML = header[0]["NAME"]["TITLE"];

  document.getElementById("img").style.position = "relative";
  document.getElementById("img").style.paddingTop = "3px";
  document.getElementById("img").style.width = "100%";
  document.getElementById("img").style.height = "90%";
  document.getElementById("img").style.filter = "drop-shadow(1px 0px 0.5px black)";

  // if (header[0]["SHADOW"] == "true") {
  //   document.getElementById("img").style.filter = "drop-shadow(5px 5px 5px #222)";
  // }

  var datetime = new Date().toLocaleTimeString("en-US", {
    hour12: false,
    hour: "numeric",
    minute: "numeric",
  });

  // var date = new Date().toDateString();

  const today = new Date();
  const yyyy = today.getFullYear();
  let mm = today.getMonth() + 1; // Months start at 0!
  let dd = today.getDate();

  if (dd < 10) dd = "0" + dd;
  if (mm < 10) mm = "0" + mm;

  const formattedToday = dd + "/" + mm + "/" + yyyy;

  // document.getElementById('DATE').value = formattedToday;

  if (header[0]["DATE"] == "true") {
    document.getElementById("date").textContent = formattedToday;
  }
  if (header[0]["TIME"] == "false") {
    document.getElementById("date").textContent = datetime;
  }

  document.getElementById("date").style.fontSize = "9px";
  document.getElementById("date").style.color = "white";
  document.getElementById("date").style.marginTop = "1px";
  document.getElementById("date").style.textAlign = "end";
  document.getElementById("date").style.textShadow = "2px 2px 2px black";
  document.getElementById("date").style.fontFamily = "sans-serif";
}

//=====================================CONTAINER==============================================

function SetMyTable(data) {
  tableInfo = data["TABLE"];
  tRows = tableInfo["T_ROWS"];
  tCols = tableInfo["T_COLS"];

  var T_RECORDS = tableInfo["T_RECORDS"];

  var TableInfo = `<table id="t1" class='text-center'>`;

  // TableInfo += "<tr style='position: sticky; top:0;'>";
  // for (var col = 0; col < tCols; col++) {
  //   TableInfo += "<td id= TH" + col + " >" + col + "</td>";
  // }

  // TableInfo += "</tr>";

  for (var row = 0; row < tRows; row++) {
    TableInfo += "<tr style='top:0; bottom:0'; >";
    for (var col = 0; col < tCols; col++) {
      TableInfo +=
        "<td id= " + row + "_" + col + ">" + row + "_" + col + "</td>";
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
  document.getElementById("Container").style.height = "75%";
  document.getElementById("t1").style.border = "none";//tableInfo["TABLECOLOR"];
  document.getElementById('t1').style.tableLayout = "fixed";
  document.getElementById('t1').style.width = "100%";
  document.getElementById('t1').style.height = "100%";
}

function SetFooter(data) {
  var footer = data["FRAME_FOOTER"];
  if (footer[0]["MARQUEE"]["START"] == "true") {
    document.getElementById(
      "Footer"
    ).innerHTML = `<marquee id='MQ'>${footer[0]["NAME"]}</marquee>`;
  } else {
    document.getElementById(
      "Footer"
    ).innerHTML = `<p id='MQ'>${footer[0]["NAME"]}</p>`;
    document.getElementById("MQ").style.textAlign = "center";
    document.getElementById("MQ").style.margin = 0;
  }
  document.getElementById("Footer").style.color = footer[0]["COLOR"];
  document.getElementById("Footer").style.textAlign = footer[0]["ALIGN"];
  document.getElementById("Footer").style.fontSize = footer[0]["SIZE"];
  document.getElementById("Footer").style.fontFamily = footer[0]["FONT"];
  document.getElementById("Footer").style.textShadow = "2px 2px 2px  black";
  document.getElementById("Footer").style.bottom = 0;
  document.getElementById("Footer").style.position = "absolute";
  // document.getElementById("Footer").style.height = "5%";
  document.getElementById("Footer").style.width = "100%";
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
      DataTime = setTimeout(myTimer, data["DATA_BINDING"]["REFRESH_INTERVAL"]);
    })
    .catch((error) => {
      clearTimeout(DataTime);
      DataTime = setTimeout(myTimer, 100);
    });
}
function ShowDataTimer() {
  ShowData();
}

var RowIndex = 0;
var ColIndex = 0;
var check = 0;
function ShowData() {
  if (Paradata == undefined) {
    return;
  }
  clearTimeout(ShowTimer);
  ShowTimer = setTimeout(ShowDataTimer, data.DATA_BINDING.DATA_FLIP);
  var DataIsFinish = false;

  tableInfo = data["TABLE"];
  // tablename = tableInfo['T_HEADER'];
  Rowinfo = tableInfo["T_ROWS"];
  var Rows = Paradata["Data"]["ROWS"];
  for (var i = 0; i < data.TABLE.T_ROWS; i++) {
    if (ColIndex < Rows.length) {
      RowIndex++;

      for (j = 0; j < data.TABLE.T_COLS; ) {
        check = j;
        if (ColIndex != Rows.length) {
          if (j >= data.TABLE.T_COLS) {
            break;
          }

          var rows = Rows[ColIndex]["COLS"];

          var TID = i + "_" + j;
          var DID = i + "_" + j;
          // var progress="pro";
          var progressbar = ColIndex;

          var progressunit = ColIndex + 50;

          document.getElementById(TID).innerHTML =
            "<div id='" +
            progressbar +
            "' role='progressbar'  aria-valuemin='0'aria-valuemax='100'  style='--value:" +
            rows[0]["VALUE"] +
            ";'></div><span id='" +
            progressunit +
            "' >" +
            rows[0]["NAME"] +
            " " +rows[0]["UNIT"]
            +    
            "</span>";

          ColIndex++;


          document.getElementById(progressunit).style.fontSize = "12px";
          document.getElementById(progressunit).style.position = "absolute";
          document.getElementById(progressunit).style.textShadow =
            "2px 2px 2px black";
          document.getElementById(progressunit).style.color = "white";
   
          // document.getElementById(progressunit).style.top = "15%";
          document.getElementById(progressunit).style.left="55%";
          document.getElementById(progressbar).style.transform =
              "translate(5%, 5%)";

          document.getElementById(progressbar).style.textShadow =
            "2px 2px 2px black";
          document.getElementById(progressbar).style.color = "white";

         

          if (tRows == 1) {
            document.getElementById(progressbar).style.width = "auto";
            document.getElementById(progressbar).style.height = "70%";
            document.getElementById(progressbar).style.verticalAlign = "middle";
            document.getElementById(progressbar).style.left = "0";
            document.getElementById(progressbar).style.top = "0";
            document.getElementById(progressbar).style.bottom = "25%";
            document.getElementById(progressbar).style.right = "0";
            document.getElementById(progressbar).style.margin = "auto";
            document.getElementById(progressbar).style.transform =
            "translate(0%)";
            document.getElementById(progressunit).style.width="100%";
            document.getElementById(progressunit).style.left="0%";
            //  document.getElementById(progressunit).style.textAlign="center";
            document.getElementById(progressunit).style.bottom = "0";
            document.getElementById(progressunit).style.margin = "auto";
          }
        } else {
          for (j = check; j < data.TABLE.T_COLS; j++) {
             
              var TID = i + "_" + j;
              document.getElementById(TID).innerHTML = " ";
              document.getElementById(TID).style.backgroundColor =
                "transparent ";
          }
          DataIsFinish = true;
        }
        j++;
      }
    } else {
      DataIsFinish = true;
      for (j = 0; j < data.TABLE.T_COLS; j++) {
          if(tCols%2!= 0){
          var TID = i + "_" + j;
          document.getElementById(TID).innerHTML = " ";
          document.getElementById(TID).style.backgroundColor = "transparent ";
        }
        else{
          break;
        }
      }

      // if (Rows.length % Rowinfo == 0) {
      //   break;
      // }
    }
  } 
  if (DataIsFinish == true) {
    RowIndex = 0;
    ColIndex = 0;
  }
}
