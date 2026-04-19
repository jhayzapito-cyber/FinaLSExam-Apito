let students = JSON.parse(localStorage.getItem("students")) || [];
let currentIndex = null;

// SWITCH SECTIONS
function showSection(sectionID){
    const sections = document.querySelectorAll('.content, .homecontent');

    sections.forEach(sec => sec.style.display = "none");

    document.getElementById(sectionID).style.display = "block";

    if(sectionID === "read"){
        displayStudents();
    }
}

// CREATE
function saveStudent(){
    let id = document.getElementById("id").value;

    // prevent duplicate
    let exists = students.some(s => s.id === id);
    if(exists){
        alert("Student ID already exists!");
        return;
    }

    let student = {
        id: id,
        surname: document.getElementById("surname").value,
        name: document.getElementById("name").value,
        middlename: document.getElementById("middlename").value,
        address: document.getElementById("address").value,
        contact: document.getElementById("contact").value
    };

    students.push(student);
    localStorage.setItem("students", JSON.stringify(students));

    alert("Saved!");
    document.getElementById("createForm").reset();
}

// READ
function displayStudents(){
    let list = document.getElementById("studentList");
    list.innerHTML = "";

    students.forEach(s => {
        list.innerHTML += `<p>${s.id} | ${s.surname}, ${s.name}</p>`;
    });
}

// SEARCH UPDATE
function searchStudent(){
    let id = document.getElementById("searchID").value;

    currentIndex = students.findIndex(s => s.id === id);

    if(currentIndex !== -1){
        let s = students[currentIndex];

        document.getElementById("u_id").value = s.id;
        document.getElementById("u_surname").value = s.surname;
        document.getElementById("u_name").value = s.name;
        document.getElementById("u_middlename").value = s.middlename;
        document.getElementById("u_address").value = s.address;
        document.getElementById("u_contact").value = s.contact;

        document.getElementById("updateForm").style.display = "block";
    } else {
        alert("Student not found");
    }
}

// UPDATE
function updateStudent(){
    let s = students[currentIndex];

    s.surname = document.getElementById("u_surname").value;
    s.name = document.getElementById("u_name").value;
    s.middlename = document.getElementById("u_middlename").value;
    s.address = document.getElementById("u_address").value;
    s.contact = document.getElementById("u_contact").value;

    localStorage.setItem("students", JSON.stringify(students));
    alert("Updated!");
}

// SEARCH DELETE
function searchDelete(){
    let id = document.getElementById("deleteID").value;

    currentIndex = students.findIndex(s => s.id === id);

    if(currentIndex !== -1){
        let s = students[currentIndex];

        document.getElementById("deleteInfo").innerHTML =
            `${s.id} | ${s.surname}, ${s.name}`;

        document.getElementById("deleteBtn").style.display = "block";
    } else {
        alert("Student not found");
    }
}

// DELETE
function deleteStudent(){
    students.splice(currentIndex,1);
    localStorage.setItem("students", JSON.stringify(students));

    alert("Deleted!");
    document.getElementById("deleteInfo").innerHTML = "";
    document.getElementById("deleteBtn").style.display = "none";
}

// CLEAR FORM
document.getElementById("clrbtn").addEventListener("click", () => {
    document.getElementById("createForm").reset();
});