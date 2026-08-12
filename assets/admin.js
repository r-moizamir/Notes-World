//Searching
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('liveSearchInput');
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            var value = this.value.toLowerCase();
            var rows = document.querySelectorAll('#studentTableBody tr');
            
            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                if(text.indexOf(value) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    }
});

// Edit Modal with Data
function openEditModal(id, mis, name, dept, sem, sec, email, pass) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_mis').value = mis;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_dept').value = dept;
    document.getElementById('edit_sem').value = sem;
    document.getElementById('edit_sec').value = sec;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_password').value = pass;
    
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}

// Password Visibility
function toggleTablePass(id) {
    var input = document.getElementById('passInput_' + id);
    var icon = document.getElementById('passIcon_' + id);
    if (input.type === "password") { 
        input.type = "text"; 
        icon.classList.remove("fa-eye"); 
        icon.classList.add("fa-eye-slash"); 
    } else { 
        input.type = "password"; 
        icon.classList.remove("fa-eye-slash"); 
        icon.classList.add("fa-eye"); 
    }
}

function toggleAdminPass() {
    var input = document.getElementById('admin_pass');
    var icon = document.getElementById('admin_pass_icon');
    if (input.type === "password") { 
        input.type = "text"; 
        icon.classList.remove("fa-eye"); 
        icon.classList.add("fa-eye-slash"); 
    } else { 
        input.type = "password"; 
        icon.classList.remove("fa-eye-slash"); 
        icon.classList.add("fa-eye"); 
    }
}