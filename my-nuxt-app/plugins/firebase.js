 import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-analytics.js";

  const firebaseConfig = {
    apiKey: "AIzaSyDVzyhaXNHBOnH-q2j81LZl8ECYEGhGKaw",
    authDomain: "chat-app-dc015.firebaseapp.com",
    projectId: "chat-app-dc015",
    storageBucket: "chat-app-dc015.firebasestorage.app",
    messagingSenderId: "618520186093",
    appId: "1:618520186093:web:571a84fba9d2abf2fe50e4",
    measurementId: "G-CF91V33W4K"
  };

  // Initialize Firebase
  let app = null ; 
  if(!firebaseConfig.app.length){
     app = initializeApp(firebaseConfig);
  }
 

