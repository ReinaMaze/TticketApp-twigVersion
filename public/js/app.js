// Toggle ticket form
function toggleForm() {
    const form = document.getElementById('ticketForm');
    if (form.style.display === 'none') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}

// Delete confirmation
let deleteTicketId = null;

function confirmDelete(id) {
    deleteTicketId = id;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    deleteTicketId = null;
    document.getElementById('deleteModal').style.display = 'none';
}

function deleteTicket() {
    if (deleteTicketId) {
        window.location.href = `/tickets/${deleteTicketId}/delete`;
    }
}

// Close modal on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDeleteModal();
    }
});