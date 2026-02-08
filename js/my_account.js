// Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyDz5t6mlBzXq7bjK3PGOGyEBo_WzjsHYME",
    authDomain: "tewuneed-marketplace.firebaseapp.com",
    projectId: "tewuneed-marketplace",
    storageBucket: "tewuneed-marketplace.appspot.com",
    messagingSenderId: "999093621738",
    appId: "1:999093621738:web:87b68aa3a5a5ebca395893",
    measurementId: "G-8WNLD8T7GY"
};

// Initialize Firebase
firebase.initializeApp(firebaseConfig);
const auth = firebase.auth();
const db = firebase.firestore();

// Sign Out Handler
document.getElementById('signOutButton').addEventListener('click', () => {
    auth.signOut()
        .then(() => {
            Toastify({
                text: "Logout berhasil!",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#28a745",
            }).showToast();

            setTimeout(() => {
                window.location.href = 'login.html';
            }, 1000);
        })
        .catch((error) => {
            console.error("Error during sign out:", error);
            alert("Terjadi kesalahan saat logout.");
        });
});

// Load user data on page load
auth.onAuthStateChanged(user => {
    if (user) {
        // Populate account information
        document.getElementById('displayName').value = user.displayName || "User";
        document.getElementById('email').value = user.email;

        // Fetch order history from Firestore
        fetchOrderHistory(user.uid);
    } else {
        // Redirect to login if not authenticated
        window.location.href = 'login.html';
    }
});

// Edit Profile Form Submission
document.getElementById('editProfileForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const displayName = document.getElementById('displayName').value.trim();

    try {
        const user = auth.currentUser;
        if (user) {
            await user.updateProfile({ displayName });
            Toastify({
                text: "Profile updated successfully!",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#28a745",
            }).showToast();
        }
    } catch (error) {
        Toastify({
            text: "Failed to update profile.",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#dc3545",
        }).showToast();
    }
});

// Change Password Form Submission
document.getElementById('changePasswordForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (newPassword !== confirmPassword) {
        Toastify({
            text: "Passwords do not match.",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#dc3545",
        }).showToast();
        return;
    }

    try {
        const user = auth.currentUser;
        if (user) {
            const credential = firebase.auth.EmailAuthProvider.credential(
                user.email,
                currentPassword
            );
            await user.reauthenticateWithCredential(credential);

            await user.updatePassword(newPassword);
            Toastify({
                text: "Password changed successfully!",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "#28a745",
            }).showToast();
        }
    } catch (error) {
        Toastify({
            text: "Failed to change password.",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#dc3545",
        }).showToast();
    }
});

// Fetch Order History from Firestore
async function fetchOrderHistory(userId) {
    const orderListElement = document.getElementById('orderList');
    orderListElement.innerHTML = '<li class="list-group-item">Loading...</li>';

    try {
        const ordersRef = db.collection("orders").where("userId", "==", userId).orderBy("createdAt", "desc").limit(5);
        const querySnapshot = await ordersRef.get();

        if (querySnapshot.empty) {
            orderListElement.innerHTML = '<li class="list-group-item">No orders found.</li>';
            return;
        }

        let orderHtml = '';
        querySnapshot.forEach(doc => {
            const order = doc.data();
            orderHtml += `
                <li class="list-group-item">
                    Order #${doc.id}: ${order.products.map(p => p.name).join(', ')}
                </li>
            `;
        });

        orderListElement.innerHTML = orderHtml;
    } catch (error) {
        orderListElement.innerHTML = '<li class="list-group-item">Failed to load orders.</li>';
        console.error("Error fetching orders:", error);
    }
}