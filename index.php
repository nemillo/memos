<!doctype html>
<html>
  <head>
    <!-- Required meta tags -->
   <meta charset="utf-8">
   <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css"
    />
   <script src="https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js"></script>
   <script type="module" src="https://cdn.jsdelivr.net/npm/zero-md@3?register"></script>
   <style>
    .modal-fader {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      z-index: 99998;
      background: rgba(0,0,0,0.8);
    }
    .modal-fader.active {
      display: block;
    }
    .modal-window {
      display: none;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      z-index: 99999;
      background: #fff;
      padding: 20px;
      border-radius: 5px;
      top: 50px;
    }
    .modal-window.active {
      display: block;
    }
    .modal-window.active.faded {
      z-index: 99998;
    }
    .modal-window-nested {
      display: none;
      position: absolute;
      left: 50%;
      transform: translateX(-30%);
      z-index: 99999;
      background: #fff;
      padding: 20px;
      border-radius: 5px;
      top: 50px;
    }
    .modal-window-nested.active {
      display: block;
    }
    </style> 
    <title>Memos</title>
  </head>
 
  <body>
    
    <h1>Memos</h1>
      <nav>
        <a href="#" name="newnotebtn" class="NewNote" data-target="modal-newnote">New Memo</a>
      </nav>
    <br>
    <br>
     
    <div id="NotesList">
      <?php
	
	$output = '
  	<table>
      <thead>
        <tr>
          <th name="ID" class="ordercol">ID</th>
          <th name="Filename" class="ordercol">Filename</th>
          <th name="Size" class="ordercol">Size</th>';
     $output .= '</th>
        </tr>
      </thead>
      <tbody>
  ';
  
       
    foreach (glob("*.md") as $index=>$filename) {
        $output .= '
        <tr>
           <td>'.$index.'</td>
           <td>'.$filename.'</td>
           <td>'.filesize($filename).'</td>';
           $output .= '</td>
           <td><button name="viewnotebtn" class="ViewNote" data-target="modal-viewnote">View Note</button></td>
           <td><button name="editnotebtn" class="EditNote" data-target="modal-editnote">Edit Note</button></td>
           <td><button name="removenotebtn" class="RemoveNote" data-target="modal-removenote">Remove Note</button></td>
        </tr>
    ';
    }
    $output .= '
    </tbody>
    </table><br>
    ';
  
    echo $output;
	
	
	?>
    </div>
        
    <div id="modal-viewnote" class="modal-window">
      <h2>View Memo</h2>
      <div id="ViewNote">
      </div> 
      <button type ="button" class="modal-hide">Close</button>
    </div>

     
    <div id="modal-newnote" class="modal-window">
      <h2>New Memo</h2>
      <form accept-charset="utf-8" action="insertnote.php" method="POST">
      <textarea id="content" name="content" value=""></textarea>
      <label for="filename">File Name</label>
      <input type="text" id="filename" name="filename">
 	  <div id="NewNote">
      </div>
      <br>
      <button type="submit" class="">Insert Memo</button>
      <button type ="button" class="modal-hide">Close</button>
      </form>
    </div>

   
    <div id="modal-removenote" class="modal-window">
      <h2>Remove Memo</h2>  
      <form accept-charset="utf-8" action="removenote.php" method="POST">
      <h4>Are you sure?</h4>
      <input type="text" name="removeNoteID" id="removeNoteID">
      <button type="submit" class="">Yes, remove</button>
      <button type ="button" class="modal-hide">No</button>
      </form>
    </div>

    <div id="modal-editnote" class="modal-window">
      <h2>Edit memo</h2>
      <form accept-charset="utf-8" action="inserteditednote.php" method="POST">
      <textarea id="editcontent" name="editcontent" value=""></textarea>
      <label for="editfilename">File Name</label>
      <input type="text" id="editfilename" name="filename">
 	  <div id="EditNote">
      </div>
      <br>
      <button type="submit" class="">Save changes</button>
      <button type ="button" class="modal-hide">Close</button>
      </form>
    </div>
      

    <div class="modal-fader"></div>

<script>
function showModalWindow (buttonEl) {
    var modalTarget = "#" + buttonEl.getAttribute("data-target");
    
    document.querySelector(".modal-fader").className += " active";
    document.querySelector(modalTarget).className += " active";
}

function showModalNestedWindow (buttonEl) {
    var modalTarget = "#" + buttonEl.getAttribute("data-target");
    var modalActiveWindows = document.querySelectorAll(".modal-window.active");
    
    modalActiveWindows.forEach(function (modalActiveWindow) {
        modalActiveWindow.className += " faded";
    });

    document.querySelector(".modal-fader").className += " active";
    document.querySelector(modalTarget).className += " active";
}

function hideAllModalWindows () {
    var modalFader = document.querySelector(".modal-fader");
    var modalWindows = document.querySelectorAll(".modal-window");
    
    if(modalFader.className.indexOf("active") !== -1) {
        modalFader.className = modalFader.className.replace("active", "");
    }
    
    modalWindows.forEach(function (modalWindow) {
        if(modalWindow.className.indexOf("active") !== -1) {
            modalWindow.className = modalWindow.className.replace("active", "");
        }
    });
}

function hideAllModalNestedWindows () {
    var modalFader = document.querySelector(".modal-fader");
    var modalNestedWindows = document.querySelectorAll(".modal-window-nested");
    var modalActiveWindows = document.querySelectorAll(".modal-window.active");

    if(modalFader.className.indexOf("active") !== -1) {
        modalFader.className = modalFader.className.replace("active", "");
    }
    
    modalNestedWindows.forEach(function (modalNestedWindow) {
        if(modalNestedWindow.className.indexOf("active") !== -1) {
            modalNestedWindow.className = modalNestedWindow.className.replace("active", "");
        }
    });

    modalActiveWindows.forEach(function (modalActiveWindow) {
        if(modalActiveWindow.className.indexOf("faded") !== -1) {
            modalActiveWindow.className = modalActiveWindow.className.replace("faded", "");
        }
    });
}

document.querySelectorAll(".open-modal").forEach(function (trigger) {
  trigger.addEventListener("click", function () {
    hideAllModalWindows();
    showModalWindow(this);
  });
});

document.querySelectorAll(".open-modal-nested").forEach(function (trigger) {
  trigger.addEventListener("click", function () {
    showModalNestedWindow(this);
  });
});
    
document.querySelectorAll(".modal-hide").forEach(function (closeBtn) {
  closeBtn.addEventListener("click", function () {
    hideAllModalWindows();
  });
});

document.querySelectorAll(".modal-hide-nested").forEach(function (closeBtn) {
  closeBtn.addEventListener("click", function () {
    hideAllModalNestedWindows();
  });
});
    
document.querySelector(".modal-fader").addEventListener("click", function () {
  hideAllModalNestedWindows();  
  hideAllModalWindows(); 
});


document.addEventListener('click', function(event) {
  if (event.target.name == "removenotebtn") {
    showModalWindow(event.target);
    var tr=event.target.closest('tr');
    var data=tr.children;
    document.getElementById("removeNoteID").value = data[1].innerText;
  }

  if (event.target.name == "viewnotebtn") {
    showModalWindow(event.target);
    var tr=event.target.closest('tr');
    var data=tr.children;
    document.getElementById("ViewNote").innerHTML = '<zero-md src="' + data[1].innerText + '"></zero-md>';
  }
    
  if (event.target.name == "newnotebtn") {
    showModalWindow(event.target);
    document.getElementById("NewNote").innerHTML = '<textarea id="my-text-area">Type Some Markdown </textarea>';
    const easymde = new EasyMDE({element: document.getElementById('my-text-area')});
    easymde.codemirror.on("change", () => {
    document.getElementById("content").value = easymde.value();
    });
  }
    
  if (event.target.name == "editnotebtn") {
    showModalWindow(event.target);
    document.getElementById("EditNote").innerHTML = '<textarea id="edit-text-area"></textarea>';
    const easymde = new EasyMDE({element: document.getElementById('edit-text-area')});
    var tr=event.target.closest('tr');
    var data=tr.children;
    document.getElementById("editfilename").value = data[1].innerText;
    var request = new XMLHttpRequest();
    request.open('POST', 'editnote.php', true);
    request.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    request.onreadystatechange = function() {
      if (this.status >= 200 && this.status < 400) {
      // Success!
      var resp = this.response;
      easymde.value(resp);
      } else {
      // We reached our target server, but it returned an error
      }
    };
    request.onerror = function() {
      console.log("Request error");
      // There was a connection error of some sort
    };
    request.send('editfilename='+data[1].innerText);
    easymde.codemirror.on("change", () => {
    document.getElementById("editcontent").value = easymde.value();                                       });      
  }
});
 
</script>

</body>
</html>