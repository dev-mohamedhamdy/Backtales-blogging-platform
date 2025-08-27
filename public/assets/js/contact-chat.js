  document.querySelectorAll('.send-data').forEach(button => {
    button.addEventListener('click', function () {
      let rawData = this.dataset.message;

      try {
        let data = JSON.parse(rawData);

        // HTML
        if(data.toReply == "true"){
          let messageHTML = `
            <li class="d-flex justify-content-between mb-4">
              <img src="${data.user.avatar}" alt="avatar"
                class="rounded-circle d-flex align-self-start me-3 shadow-1-strong" width="60">
              <div class="card w-100">
                <div class="card-header d-flex justify-content-between p-3">
                  <p class="h5 mb-0">${data.user.name}</p>
                  <p class="text-muted small mb-0"><i class="far fa-clock"></i> Just now</p>
                </div>
                <div class="card-body">
                  <p class="mb-0 fw-bold">
                    ${data.subject}
                  </p>
                  <p class="mb-0 mt-2">
                    ${data.message}
                  </p>
                </div>
              </div>
            </li>
            <li class="d-flex justify-content-between mb-4">
              <div class="card w-100">
                <div class="card-header d-flex justify-content-between p-3">
                  <p class="fw-bold mb-0">Blogzine</p>
                  <p class="text-muted small mb-0"><i class="far fa-clock"></i> 13 mins ago</p>
                </div>
                <div class="card-body">
                  <p class="mb-0">
                  ${data.replayMs}
                  </p>
                </div>
              </div>
              <img src="assets/images/logo.svg" alt="avatar"
                class="rounded-circle d-flex align-self-start ms-3 shadow-1-strong" width="60">
            </li>
           
          `;
          document.getElementById('message-area').innerHTML = messageHTML;
        }
        if(data.toReply == "false"){
          let messageHTML = `
            <li class="d-flex justify-content-between mb-4">
              <img src="${data.user.avatar}" alt="avatar"
                class="rounded-circle d-flex align-self-start me-3 shadow-1-strong" width="60">
              <div class="card w-100">
                <div class="card-header d-flex justify-content-between p-3">
                  <p class="h5 mb-0">${data.user.name}</p>
                  <p class="text-muted small mb-0"><i class="far fa-clock"></i> Just now</p>
                </div>
                <div class="card-body">
                  <p class="mb-0 fw-bold">
                    ${data.subject}
                  </p>
                  <p class="mb-0 mt-2">
                    ${data.message}
                  </p>
                </div>
              </div>
            </li>
            <li class="bg-white mb-3 li-message">
                <div data-mdb-input-init class="form-outline">
            <textarea class="form-control bg-body-tertiary text-message" id="textAreaExample2" rows="4"></textarea>
            <label class="form-label" for="textAreaExample2">
              Send an email to <span class="fw-bold">${data.user.email}</span>
            </label>
            </div>
            <button type="button" class="btn btn-info btn-rounded float-end send-email">Send</button>
            </li>
          `;
          document.getElementById('message-area').innerHTML = messageHTML;
          
          // Send Message Button
          document.querySelector(".send-email").onclick = function() {
            let textMessage = document.querySelector(".text-message");
            if (textMessage.value.trim() !== "") {
              setTimeout(function(){
                document.querySelector(".li-message").style.display ="none";
                setTimeout(function(){
                  document.getElementById("message-area").innerHTML += `
                    <li class="d-flex justify-content-between mb-4">
                      <div class="card w-100">
                        <div class="card-header d-flex justify-content-between p-3">
                          <p class="fw-bold mb-0">Blogzine</p>
                          <p class="text-muted small mb-0"><i class="far fa-clock"></i> now</p>
                        </div>
                        <div class="card-body">
                          <p class="mb-0">
                          ${textMessage.value}
                          </p>
                        </div>
                      </div>
                      <img src="assets/images/logo.svg" alt="avatar"
                        class="rounded-circle d-flex align-self-start ms-3 shadow-1-strong" width="60">
                    </li>
                  `;
                },500)
              }, 300)

              // Ajax code in here
              console.log("Ajax code in here");
              
            }
      
          };
        }
        


		} catch (e) {
			console.error("Error in data-message:", e);
		}
    });
  });