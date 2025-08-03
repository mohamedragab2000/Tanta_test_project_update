<template>
  <div class="app-container bg-light">
    <div class="sidebar  d-none flex-column align-items-center shadow-sm   bg-white border-end"
    style="width: 20px;"
    >
      <!-- Sidebar content -->
    </div>

    <!-- Main Content Wrapper -->
    <div class="main-content-wrapper">
      <!-- Top Navigation Bar -->
      <div class="top-nav d-flex align-items-center shadow-sm py-3 px-4 bg-white border-bottom">
        <div class="search-container flex-grow-1 me-4" style="max-width: 500px;">
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
              <i class="bi bi-search text-secondary"></i>
            </span>
            <input
              type="text"
              class="form-control bg-light border-start-0 py-2"
              placeholder="Search tickets, users, or status..."
              style="box-shadow: none;"
            />
          </div>
        </div>

        <div class="d-flex align-items-center gap-4 ms-auto">
          <div class="d-none d-lg-flex align-items-center gap-4">
            <div class="position-relative">
              <button class="btn btn-link p-0 text-decoration-none">
                <i class="bi bi-bell fs-5 text-dark"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                  3
                </span>
              </button>
            </div>
            <button class="btn btn-link p-0 text-decoration-none">
              <i class="bi bi-moon-fill fs-5 text-dark"></i>
            </button>
          </div>

          <div class="profile d-flex align-items-center gap-3 ms-2">
            <img
              width="40"
              height="40"
              class="rounded-circle border border-3 border-primary"
              style="object-fit: cover;"
              :src="userImage"
              alt="Profile"
            />
            <div class="d-none d-lg-flex flex-column">
              <h6 class="mb-0 fw-bold text-dark">{{ user.first_name }} {{ user.last_name }}</h6>
              <small class="text-muted">{{ user.email }}</small>
            </div>
          </div>

          <div class="d-block d-lg-none ms-2">
            <button class="btn btn-link p-0">
              <i class="bi bi-three-dots-vertical fs-5 text-dark"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Ticket and Chat Section -->
      <div class="content-body d-flex h-100">
        <!-- Left Panel - Recent Tickets -->
        <div class="left-panel bg-white border-end" style="width: 420px; min-width: 350px;">
          <div class="p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <div>
                <h4 class="mb-1 fw-bold text-dark">Recent Tickets</h4>
                <small class="text-muted">{{ filteredTickets.length }} tickets found</small>
              </div>
              <button 
                @click="showCreateTicketModal"
                class="btn btn-primary rounded-pill px-3 py-2 shadow-sm" 
                style="background-color: #7c3aed; border-color: #7c3aed;"
              >
                <i class="bi bi-plus-lg me-1"></i>
                New Ticket
              </button>
            </div>

            <div class="d-flex gap-2 mb-4">
              <div class="position-relative flex-grow-1">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y text-muted ms-3"></i>
                <input
                  type="text"
                  placeholder="Search tickets..."
                  class="form-control ps-5 py-2 border-0 bg-light rounded-pill"
                />
              </div>
              <button class="btn btn-light rounded-pill px-3">
                <i class="bi bi-funnel"></i>
              </button>
            </div>

            <div class="d-flex flex-column gap-3" style="max-height: calc(100vh - 200px); overflow-y: auto;">
              <div 
                v-for="ticket in tickets" 
                :key="ticket.id" 
                class="card border-0 shadow-sm hover-card cursor-pointer transition-all" 
                @click="selectTicket(ticket)"
                :class="{ 'border-primary border-2 bg-primary bg-opacity-10': selectedTicket?.id === ticket.id }"
                style="border-left: 4px solid #7c3aed;"
              >
                <div class="card-body p-3">
                  <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; font-size: 14px; background-color: #7c3aed;">
                      {{ ticket.avatar }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                      <h6 class="mb-1 fw-bold text-dark text-truncate">{{ ticket.user }}</h6>
                      <small class="text-muted">{{ ticket.date }}</small>
                    </div>
                  </div>
                  
                  <p class="text-secondary mb-3 lh-sm" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                    {{ ticket.message }}
                  </p>
                  
                  <div class="d-flex flex-wrap gap-2">
                    <span :class="`badge rounded-pill ${getStatusBadgeClass(ticket.status)} px-2 py-1`" style="font-size: 11px;">
                      <i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>
                      {{ ticket.status }}
                    </span>
                    <span :class="`badge rounded-pill ${getPriorityBadgeClass(ticket.priority)} px-2 py-1`" style="font-size: 11px;">
                      <i class="bi bi-exclamation-triangle-fill me-1" style="font-size: 10px;"></i>
                      {{ ticket.priority }}
                    </span>
                    <span class="badge rounded-pill bg-info text-white px-2 py-1" style="font-size: 11px;">
                      <i class="bi bi-app me-1" style="font-size: 10px;"></i>
                      {{ ticket.app }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Panel - Chat -->
        <div class="right-panel d-flex flex-column flex-grow-1 bg-light">
          <div v-if="selectedTicket" class="chat-area flex-grow-1 p-4 d-flex flex-column">
            <!-- Ticket Details Section -->
            <div class="card border-0 shadow-sm mb-4">
              <div class="card-header bg-white border-0 py-3">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white fw-bold" style="width: 50px; height: 50px;">
                    {{ selectedTicket.avatar }}
                  </div>
                  <div class="flex-grow-1">
                    <h5 class="mb-1 fw-bold text-dark">{{ selectedTicket.user }}</h5>
                    <div class="d-flex align-items-center gap-3">
                      <small class="text-muted">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ selectedTicket.date }}
                      </small>
                      <span :class="`badge rounded-pill ${getStatusBadgeClass(selectedTicket.status)} px-2 py-1`" style="font-size: 11px;">
                        {{ selectedTicket.status }}
                      </span>
                    </div>
                  </div>
                  <button 
                    @click="showReplyModal"
                    class="btn btn-primary btn-sm px-3 py-2"
                  >
                    <i class="bi bi-reply-fill me-1"></i>
                    Reply
                  </button>
                </div>
              </div>
              
              <div class="card-body">
                <div class="mb-3">
                  <h6 class="fw-bold text-dark mb-2">
                    <i class="bi bi-chat-text me-2 text-primary"></i>
                    Ticket Description
                  </h6>
                  <p class="text-secondary mb-0 lh-base">{{ selectedTicket.message }}</p>
                </div>

                <div v-if="selectedTicket.attachment" class="mb-3">
                  <h6 class="fw-bold text-dark mb-2">
                    <i class="bi bi-paperclip me-2 text-primary"></i>
                    Attachment
                  </h6>
                  <a 
                    :href="`http://localhost:8000/storage/${selectedTicket.attachment}`" 
                    target="_blank"
                    class="d-inline-flex align-items-center gap-2 text-decoration-none btn btn-outline-primary btn-sm"
                  >
                    <i class="bi bi-download"></i>
                    {{ selectedTicket.attachment.split('/').pop() }}
                  </a>
                </div>

                <div class="d-flex flex-wrap gap-2">
                  <span :class="`badge rounded-pill ${getPriorityBadgeClass(selectedTicket.priority)} px-3 py-2`">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ selectedTicket.priority }}
                  </span>
                  <span class="badge rounded-pill bg-info text-white px-3 py-2">
                    <i class="bi bi-app me-1"></i>
                    {{ selectedTicket.app }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Replies Section -->
            <div class="replies-container flex-grow-1 mb-3" style="min-height: 300px;">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-bold text-dark">
                  <i class="bi bi-chat-dots me-2 text-primary"></i>
                  Conversation ({{ replies.length }})
                </h6>
              </div>
              
              <div class="replies-scroll" style="max-height: 400px; overflow-y: auto;">
                <div v-if="replies.length === 0" class="text-center py-5">
                  <i class="bi bi-chat-square-text fs-1 text-muted mb-3"></i>
                  <h6 class="text-muted">No replies yet</h6>
                  <small class="text-muted">Be the first to reply to this ticket</small>
                </div>
                
                <div v-for="reply in replies" :key="reply.id" class="card border-0 shadow-sm mb-3">
                  <div class="card-body p-3">
                    <div class="d-flex align-items-start gap-3">
                      <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" 
                           :class="reply.is_current_user ? 'bg-success' : 'bg-secondary'" 
                           style="width: 36px; height: 36px; font-size: 13px;">
                        {{ reply.user.charAt(0) }}
                      </div>
                      <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <h6 class="mb-0 fw-bold text-dark">{{ reply.user }}</h6>
                          <small class="text-muted">{{ formatDate(reply.created_at) }}</small>
                          <span v-if="reply.is_current_user" class="badge bg-success rounded-pill px-2 py-1" style="font-size: 10px;">You</span>
                        </div>
                        <h6 class="fw-semibold text-primary mb-2">{{ reply.title }}</h6>
                        <p class="mb-2 text-secondary lh-base">{{ reply.message }}</p>
                        <div v-if="reply.attachment" class="mt-2">
                          <a :href="`http://localhost:8000/storage/${reply.attachment}`" 
                             target="_blank" 
                             class="d-inline-flex align-items-center gap-1 text-decoration-none btn btn-outline-secondary btn-sm">
                            <i class="bi bi-paperclip"></i>
                            <span style="font-size: 12px;">{{ reply.attachment.split('/').pop() }}</span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-else class="d-flex align-items-center justify-content-center h-100">
            <div class="text-center py-5">
              <i class="bi bi-ticket-detailed display-1 text-muted mb-4"></i>
              <h4 class="fw-bold text-dark mb-2">Select a Ticket</h4>
              <p class="text-muted mb-4">Choose any ticket from the left panel to view details and start a conversation</p>
              <button @click="showCreateTicketModal" class="btn btn-primary px-4 py-2">
                <i class="bi bi-plus-lg me-2"></i>
                Create New Ticket
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'
import { useRoute } from 'vue-router'

const route = useRoute()
const tickets = ref([])
const filteredTickets = ref([])
const selectedTicket = ref(null)
const replies = ref([])
const newReply = ref('')
const replyTitle = ref('')
const replyFile = ref(null)
const searchQuery = ref('')
const user = ref({
  id: null,
  first_name: '',
  last_name: '',
  email: '',
  projects: []
})
const isLoading = ref(false)
const error = ref(null)
const userImage = 'https://plus.unsplash.com/premium_photo-1689977968861-9c91dbb16049?fm=jpg&q=60&w=3000';
const currentProjectId = ref(null)
const selectedFile = ref(null)

// Helper functions
const getStatusBadgeClass = (status) => {
  switch(status.toLowerCase()) {
    case 'open': return 'bg-success'
    case 'in_progress': return 'bg-warning'
    case 'resolved': return 'bg-primary'
    case 'closed': return 'bg-secondary'
    default: return 'bg-info'
  }
}

const getPriorityBadgeClass = (priority) => {
  switch(priority.toLowerCase()) {
    case 'high': return 'bg-danger'
    case 'medium': return 'bg-warning'
    case 'low': return 'bg-success'
    default: return 'bg-info'
  }
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', { 
    month: 'short', 
    day: 'numeric', 
    year: 'numeric', 
    hour: '2-digit', 
    minute: '2-digit' 
  })
}

// Fetch user profile
const fetchUserProfile = async () => {
  try {
    isLoading.value = true
    error.value = null

    const response = await fetch('http://localhost:8000/api/user/profile', {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    })

    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`)
    }
    
    const responseData = await response.json()
    if (responseData.user) {
      user.value = {
        ...user.value,
        ...responseData.user,
        projects: responseData.user.projects || []
      }
    }
  } catch (err) {
    error.value = err.message || 'Failed to load user data'
    console.error('Fetch error:', err)
  } finally {
    isLoading.value = false
  }
}

// Fetch tickets - using project ID from route
const fetchTickets = async () => {
  try {
    console.log('Fetching tickets for project ID:', currentProjectId.value)
    const response = await axios.get(
      `http://localhost:8000/api/user/projects/${currentProjectId.value}/tickets`,
      {
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      }
    )
    
    tickets.value = response.data.tickets.map(ticket => ({
      id: ticket.id,
      title: ticket.title_ticket,
      user: ticket.user_creator?.name || `${user.value.first_name} ${user.value.last_name}`,
      date: formatDate(ticket.created_at),
      message: ticket.description__ticket,
      avatar: ticket.user_creator?.name ? ticket.user_creator.name.charAt(0) : 
             (user.value.first_name ? user.value.first_name.charAt(0) : 'U'),
      status: ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1),
      priority: ticket.priority.charAt(0).toUpperCase() + ticket.priority.slice(1) + ' Priority',
      app: ticket.ticket_from,
      attachment: ticket.attachment
    }))
    
    filteredTickets.value = [...tickets.value]
    console.log('Fetched tickets:', tickets.value)
    
  } catch (err) {
    console.error('Error fetching tickets:', err)
    Swal.fire({
      title: 'Error!',
      text: 'Failed to load tickets. Please try again later.',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
  }
}

// Fetch replies for a ticket - using ticket ID from selected ticket
const fetchReplies = async (ticketId) => {
  if (!ticketId) {
    console.error('No ticket ID provided for fetching replies')
    return
  }
  
  try {
    console.log(`Fetching replies for ticket ID: ${ticketId} in project ID: ${currentProjectId.value}`)
    const response = await axios.get(
      `http://localhost:8000/api/user/projects/${currentProjectId.value}/tickets/${ticketId}/reaplies`,
      {
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      }
    )
    
    if (!response.data.data) {
      console.log('No replies data received, setting empty array')
      replies.value = []
      return
    }
    
    replies.value = response.data.data.map(reply => ({
      id: reply.id,
      title: reply.title_replay || `Reply to Ticket #${ticketId}`,
      message: reply.message_replay,
      created_at: reply.created_at,
      user_id: reply.user_creator,
      is_current_user: reply.user_creator === user.value.id,
      user: reply.user ? `${reply.user.first_name} ${reply.user.last_name}` : 'Unknown User',
      attachment: reply.attachment || null
    }))
    
    console.log('Fetched replies:', replies.value)
    
  } catch (err) {
    console.error('Error fetching replies:', err)
    Swal.fire({
      title: 'Error!',
      text: 'Failed to load ticket replies.',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
  }
}

// Select a ticket to view details and replies
const selectTicket = async (ticket) => {
  console.log('Selected ticket:', ticket)
  selectedTicket.value = ticket
  newReply.value = ''
  replyTitle.value = ''
  replyFile.value = null
  replies.value = []
  
  console.log(`Fetching replies for ticket ID: ${ticket.id}`)
  await fetchReplies(ticket.id)
  
  nextTick(() => {
    const container = document.querySelector('.replies-scroll')
    if (container) {
      container.scrollTop = container.scrollHeight
    }
  })
}

// Show reply modal with title and message
const showReplyModal = () => {
  if (!selectedTicket.value) {
    Swal.fire({
      title: 'Error!',
      text: 'No ticket selected',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
    return
  }

  Swal.fire({
    title: 'Add Reply Details',
    html: `
      <div class="text-start">
        <div class="mb-3">
          <label class="form-label fw-bold">Reply Title *</label>
          <input id="swal-reply-title" class="form-control" 
                 placeholder="Enter reply title" 
                 value="${replyTitle.value || `Reply to Ticket #${selectedTicket.value.id}`}" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Reply Description *</label>
          <textarea id="swal-reply-message" class="form-control" rows="4" 
                    placeholder="Enter your reply description" required>${newReply.value}</textarea>
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold">Attachment</label>
          <input type="file" id="swal-reply-file" class="form-control">
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Submit Reply',
    cancelButtonText: 'Cancel',
    confirmButtonColor: '#0d6efd',
    preConfirm: () => {
      const title = document.getElementById('swal-reply-title').value
      const message = document.getElementById('swal-reply-message').value
      const fileInput = document.getElementById('swal-reply-file')
      const file = fileInput.files[0]
      
      if (!title || !message) {
        Swal.showValidationMessage('Please fill all required fields')
        return false
      }
      
      return { title, message, file }
    }
  }).then(async (result) => {
    if (result.isConfirmed) {
      replyTitle.value = result.value.title
      newReply.value = result.value.message
      replyFile.value = result.value.file
      
      await submitReply()
    }
  })
}

// Submit new reply - using ticket ID from selected ticket
const submitReply = async () => {
  if (!selectedTicket.value) {
    console.error('No ticket selected when trying to submit reply')
    return
  }
  
  if (!newReply.value.trim()) {
    Swal.fire({
      title: 'Error!',
      text: 'Please enter your reply message',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
    return
  }

  try {
    console.log(`Submitting reply to ticket ID: ${selectedTicket.value.id} in project ID: ${currentProjectId.value}`)
    const formData = new FormData()
    formData.append('title_replay', replyTitle.value || `Reply to Ticket #${selectedTicket.value.id}`)
    formData.append('message_replay', newReply.value)
    if (replyFile.value) {
      formData.append('attachment', replyFile.value)
    }

    const response = await axios.post(
      `http://localhost:8000/api/user/projects/${currentProjectId.value}/tickets/${selectedTicket.value.id}/create-reaply`,
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      }
    )

    console.log('Reply submitted successfully:', response.data)
    await fetchReplies(selectedTicket.value.id)

    newReply.value = ''
    replyTitle.value = ''
    replyFile.value = null

    Swal.fire({
      title: 'Success!',
      text: 'Your reply has been sent successfully',
      icon: 'success',
      confirmButtonColor: '#0d6efd',
      timer: 2000,
      showConfirmButton: false
    })

    nextTick(() => {
      const container = document.querySelector('.replies-scroll')
      if (container) {
        container.scrollTop = container.scrollHeight
      }
    })

  } catch (err) {
    console.error('Error submitting reply:', err)
    
    let errorMessage = 'Failed to submit reply'
    if (err.response?.data?.message) {
      errorMessage = err.response.data.message
    } else if (err.response?.data?.errors) {
      errorMessage = Object.values(err.response.data.errors).join('\n')
    }
    
    Swal.fire({
      title: 'Error!',
      text: errorMessage,
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
  }
}

// Filter tickets based on search query
const filterTickets = () => {
  if (!searchQuery.value) {
    filteredTickets.value = [...tickets.value]
    return
  }
  
  const query = searchQuery.value.toLowerCase()
  filteredTickets.value = tickets.value.filter(ticket => 
    ticket.title.toLowerCase().includes(query) || 
    ticket.message.toLowerCase().includes(query) ||
    ticket.user.toLowerCase().includes(query) ||
    ticket.status.toLowerCase().includes(query) ||
    ticket.priority.toLowerCase().includes(query) ||
    ticket.app.toLowerCase().includes(query))
}

// Create ticket modal
const showCreateTicketModal = () => {
  if (!currentProjectId.value) {
    Swal.fire({
      title: 'Error!',
      text: 'Could not determine Project ID from URL',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
    return
  }

  Swal.fire({
    title: 'Add New Ticket',
    html: `
      <div class="text-start">
        <div class="mb-3">
          <label class="form-label fw-bold">Ticket Title *</label>
          <input id="swal-title" class="form-control" placeholder="Enter Ticket Title" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label fw-bold">Priority *</label>
          <div class="d-flex flex-wrap gap-3 mt-2">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="priority" id="priority-high" value="high" checked>
              <label class="form-check-label" for="priority-high">High Priority</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="priority" id="priority-medium" value="medium">
              <label class="form-check-label" for="priority-medium">Medium Priority</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="priority" id="priority-low" value="low">
              <label class="form-check-label" for="priority-low">Low Priority</label>
            </div>
          </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label fw-bold">Ticket Type *</label>
          <select id="swal-type" class="form-select">
            <option value="Desktop window" selected>Desktop window</option>
            <option value="Application android">Application android</option>
            <option value="Desktop linux">Desktop linux</option>
            <option value="Application IOS">Application IOS</option>
          </select>
        </div>
        
        <div class="mb-3">
          <label class="form-label fw-bold">Ticket Details *</label>
          <textarea id="swal-details" class="form-control" rows="4" placeholder="Write Details for your Ticket" required></textarea>
        </div>
        
        <div class="mb-3">
          <label class="form-label fw-bold">Ticket Attachments</label>
          <div class="border rounded p-3 text-center">
            <div id="file-drop-area" class="file-drop-area">
              <p class="mb-2">Drag Your Files or Choose File</p>
              <p class="small text-muted mb-3">Support Only .png, .jpg, .pdf, .txt</p>
              <input type="file" id="swal-attachment" class="d-none" accept=".png,.jpg,.jpeg,.pdf,.doc,.docx">
              <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('swal-attachment').click()">Choose File</button>
              <div id="file-name-display" class="mt-2 small"></div>
            </div>
          </div>
        </div>
      </div>
    `,
    width: '700px',
    showCancelButton: true,
    confirmButtonText: 'Add Ticket',
    cancelButtonText: 'Cancel',
    confirmButtonColor: '#0d6efd',
    focusConfirm: false,
    didOpen: () => {
      const fileInput = document.getElementById('swal-attachment')
      const fileDropArea = document.getElementById('file-drop-area')
      const fileNameDisplay = document.getElementById('file-name-display')
      
      fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
          fileNameDisplay.textContent = `Selected: ${e.target.files[0].name}`
          selectedFile.value = e.target.files[0]
        }
      })
      
      fileDropArea.addEventListener('dragover', (e) => {
        e.preventDefault()
        fileDropArea.classList.add('bg-light')
      })
      
      fileDropArea.addEventListener('dragleave', () => {
        fileDropArea.classList.remove('bg-light')
      })
      
      fileDropArea.addEventListener('drop', (e) => {
        e.preventDefault()
        fileDropArea.classList.remove('bg-light')
        if (e.dataTransfer.files.length) {
          fileInput.files = e.dataTransfer.files
          fileNameDisplay.textContent = `Selected: ${e.dataTransfer.files[0].name}`
          selectedFile.value = e.dataTransfer.files[0]
        }
      })
    },
    preConfirm: () => {
      const title = document.getElementById('swal-title').value
      const details = document.getElementById('swal-details').value
      const priority = document.querySelector('input[name="priority"]:checked').value
      const type = document.getElementById('swal-type').value
      
      if (!title || !details) {
        Swal.showValidationMessage('Please fill all required fields')
        return false
      }
      
      return {
        title,
        details,
        priority,
        type,
        file: selectedFile.value
      }
    }
  }).then((result) => {
    if (result.isConfirmed && result.value) {
      createTicket(result.value)
    }
  })
}

const createTicket = async (ticketData) => {
  try {
    console.log('Creating new ticket for project ID:', currentProjectId.value)
    const formData = new FormData()
    formData.append('title_ticket', ticketData.title)
    formData.append('description__ticket', ticketData.details)
    formData.append('status', 'open')
    formData.append('priority', ticketData.priority)
    formData.append('ticket_from', ticketData.type)
    
    if (ticketData.file) {
      formData.append('attachment', ticketData.file)
    }

    const response = await axios.post(
      `http://localhost:8000/api/user/projects/${currentProjectId.value}/tickets/create-ticket`,
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      }
    )
    
    console.log('Ticket created successfully:', response.data)
    await fetchTickets()
    
    Swal.fire({
      title: 'Success!',
      text: 'Ticket created successfully',
      icon: 'success',
      confirmButtonColor: '#0d6efd'
    })
    
    selectedFile.value = null
  } catch (err) {
    console.error('Error creating ticket:', err)
    let errorMessage = 'Failed to create ticket'
    
    if (err.response) {
      errorMessage = err.response.data.message || errorMessage
      if (err.response.data.errors) {
        errorMessage = Object.values(err.response.data.errors).join('\n')
      }
    }
    
    Swal.fire({
      title: 'Error!',
      text: errorMessage,
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
  }
}

// Initialize component
onMounted(async () => {
  currentProjectId.value = route.params.id || route.query.id || route.params.projectId || route.query.projectId
  console.log('Initialized with project ID:', currentProjectId.value)
  
  if (!currentProjectId.value) {
    console.error('Project ID not found in URL')
    Swal.fire({
      title: 'Error!',
      text: 'Could not determine Project ID from URL',
      icon: 'error',
      confirmButtonColor: '#0d6efd'
    })
  } else {
    await fetchUserProfile()
    await fetchTickets()
  }
})
</script>
<style scoped>
.app-container {
  display: flex;
  min-height: 100vh;
  background-color: #f8f9fa;
}

.sidebar {
  width: 250px;
  min-width: 250px;
}

.main-content-wrapper {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.top-nav {
  height: 70px;
  min-height: 70px;
  backdrop-filter: blur(10px);
}

.content-body {
  flex-grow: 1;
  overflow: hidden;
  min-height: calc(100vh - 70px);
}

.left-panel {
  overflow-y: auto;
  border-right: 1px solid #e9ecef;
}

.right-panel {
  overflow: hidden;
  min-width: 0;
}

.hover-card {
  transition: all 0.2s ease-in-out;
  cursor: pointer;
}

.hover-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.cursor-pointer {
  cursor: pointer;
}

.transition-all {
  transition: all 0.2s ease-in-out;
}

.replies-scroll {
  scrollbar-width: thin;
  scrollbar-color: #6c757d #f8f9fa;
}

.replies-scroll::-webkit-scrollbar {
  width: 6px;
}

.replies-scroll::-webkit-scrollbar-track {
  background: #f8f9fa;
  border-radius: 3px;
}

.replies-scroll::-webkit-scrollbar-thumb {
  background: #6c757d;
  border-radius: 3px;
}

.replies-scroll::-webkit-scrollbar-thumb:hover {
  background: #495057;
}

.chat-area {
  min-height: calc(100vh - 70px);
}

/* Custom badge styles */
.badge {
  font-weight: 500;
  letter-spacing: 0.025em;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .left-panel {
    width: 100%;
    max-width: none;
  }
  
  .right-panel {
    display: none;
  }
  
  .left-panel.show-chat {
    display: none;
  }
  
  .right-panel.show-chat {
    display: flex;
  }
}

/* Input focus styles */
.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

/* Card hover effects */
.card {
  transition: all 0.2s ease-in-out;
}

.card:hover {
  box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
}

/* Button hover effects */
.btn {
  transition: all 0.2s ease-in-out;
}

.btn:hover {
  transform: translateY(-1px);
}

/* Profile image styling */
.profile img {
  transition: all 0.2s ease-in-out;
}

.profile img:hover {
  transform: scale(1.05);
}

/* Badge animations */
@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
  100% {
    transform: scale(1);
  }
}

.badge.bg-danger {
  animation: pulse 2s infinite;
}

/* Custom scrollbar for left panel */
.left-panel {
  scrollbar-width: thin;
  scrollbar-color: #6c757d #f8f9fa;
}

.left-panel::-webkit-scrollbar {
  width: 6px;
}

.left-panel::-webkit-scrollbar-track {
  background: #f8f9fa;
}

.left-panel::-webkit-scrollbar-thumb {
  background: #6c757d;
  border-radius: 3px;
}

.left-panel::-webkit-scrollbar-thumb:hover {
  background: #495057;
}

/* Modern glassmorphism effect for cards */
.card {
  backdrop-filter: blur(10px);
  background: rgba(255, 255, 255, 0.95);
  border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Enhanced typography */
h4, h5, h6 {
  font-weight: 700;
  letter-spacing: -0.025em;
}

.text-dark {
  color: #1a1a1a !important;
}

.text-secondary {
  color: #6c757d !important;
}

/* Loading states */
.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

/* Enhanced search input */
.form-control {
  font-size: 14px;
  font-weight: 400;
}

.form-control::placeholder {
  color: #9ca3af;
  font-weight: 400;
}

/* Status indicators */
.badge.bg-success {
  background-color: #10b981 !important;
}

.badge.bg-warning {
  background-color: #f59e0b !important;
}

.badge.bg-danger {
  background-color: #ef4444 !important;
}

.badge.bg-primary {
  background-color: #0d6efd !important;
}

.badge.bg-info {
  background-color: #06b6d4 !important;
}

.badge.bg-secondary {
  background-color: #6b7280 !important;
}
</style>