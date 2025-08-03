<template>
  <div class="layout-wrapper d-flex">
   
    <div class="sidebar d-flex flex-column align-items-center shadow py-2 py-md-3 px-3 px-md-5 bg-white" style="min-height: 100vh; min-width: 60px;">
      <!-- Sidebar content here -->
    </div>


    <div class="main-content flex-grow-1">

      <div class="top-nav d-flex align-items-center shadow-sm py-2 py-md-2 px-3 px-md-4 bg-white"
           style="position: fixed; top: 0; left: 0; right: 0 ;">
      
        <div class="search-container flex-grow-1 me-3" style="max-width: 600px;">
          <div class="input-group bg-light rounded-pill">
            <span class="input-group-text bg-transparent border-0 ps-3">
              <i class="bi bi-search text-muted"></i>
            </span>
            <input 
              type="text" 
              class="form-control bg-transparent border-0 py-2" 
              placeholder="Search here..." 
              style="box-shadow: none;"
            >
          </div>
        </div>

   
        <div class="d-flex align-items-center gap-3 ms-auto">
          <div class="d-none d-md-flex align-items-center gap-3">
            <div class="position-relative">
              <i class="bi bi-bell fs-5 text-secondary hover-pointer"></i>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                3
              </span>
            </div>
            <div>
              <i class="bi bi-moon-fill fs-5 text-secondary hover-pointer"></i>
            </div>
          </div>

   
          <div class="profile d-flex align-items-center gap-2 ms-2">
            <img
              width="40"
              height="40"
              class="rounded-circle border border-2 border-primary-subtle"
              style="object-fit: cover;"
              :src="userImage"
              alt="Profile"
            />
            <div class="d-none d-md-flex flex-column">
              <p class="mb-0 fw-semibold">{{ user.first_name }} {{ user.last_name }}</p>
              <p class="mb-0 text-muted small">{{ user.email }}</p>
            </div>
          </div>

          <div class="d-block d-md-none ms-2">
            <i class="bi bi-three-dots-vertical fs-5 text-secondary hover-pointer"></i>
          </div>
        </div>
      </div>

      <div class="page-content p-3 p-md-4 mt-5">
        <div class="card shadow border border-transparent">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h2 class="card-title mb-0">My Projects</h2>
              <div class="btn-group" role="group">
                <button 
                  v-for="status in projectStatuses" 
                  :key="status.value"
                  @click="filterProjects(status.value)"
                  type="button"
                  class="btn btn-sm"
                  :class="{
                      'btn-purple': activeFilter === status.value,
                      'btn-outline-purple': activeFilter !== status.value
                    }"
                >
                  {{ status.label }}
                </button>
              </div>
            </div>

            <div v-if="filteredProjects.length === 0" class="text-center py-4">
              <p class="text-muted">No projects found with the selected filter.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
              <div 
                v-for="project in filteredProjects" 
                :key="project.id"
                class="col"
              >
                <div 
                  class="card h-100 border border-transparent"
                  :class="{
                    'border-start-success': project.status === 'approved',
                    'border-start-warning': project.status === 'pending',
                    'border-start-danger': project.status === 'rejected'
                  }"
                >
                  <div class="card-body">
                    <h5 class="card-title">{{ project.proj_name }}</h5>
                    <p class="card-text text-muted">{{ project.description }}</p>
                  </div>
                  <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                    <span 
                      class="badge"
                      :class="{
                        'bg-success': project.status === 'approved',
                        'bg-warning text-dark': project.status === 'pending',
                        'bg-danger': project.status === 'rejected'
                      }"
                    >
                      {{ project.status }}
                    </span>
                    <small class="text-muted">Created: {{ formatProjectDate(project.created_at) }}</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      user: {
        id: null,
        first_name: '',
        last_name: '',
        email: '',
        username: '',
        date_of_birth: null,
        email_verified_at: null,
        role: '',
        created_at: null,
        updated_at: null,
        projects: []
      }, 
      activeFilter: 'all',
      projectStatuses: [
        { value: 'all', label: 'All Projects' },
        { value: 'approved', label: 'Approved' },
        { value: 'pending', label: 'Pending' },
        { value: 'rejected', label: 'Rejected' }
      ],
      userImage: 'https://plus.unsplash.com/premium_photo-1689977968861-9c91dbb16049?fm=jpg&q=60&w=3000',
      isLoading: true,
      error: null
    }
  },
  computed: {
    filteredProjects() {
      if (this.activeFilter === 'all') return this.user.projects || []
      return (this.user.projects || []).filter(project => project.status === this.activeFilter)
    }
  },
  methods: {
    filterProjects(status) {
      this.activeFilter = status
    },
    formatProjectDate(dateString) {
      if (!dateString) return 'N/A'
      const options = { year: 'numeric', month: 'short', day: 'numeric' }
      return new Date(dateString).toLocaleDateString(undefined, options)
    },
    async fetchUserProfile() {
      try {
        this.isLoading = true
        this.error = null
        
        // First await the fetch promise
        const response = await fetch('http://localhost:8000/api/user/profile', {
          method: 'GET',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('token')}`
          }
        })

        console.log('Raw response:', response)

        if (!response.ok) {
          throw new Error(`HTTP error! Status: ${response.status}`)
        }
        const responseData = await response.json()
        if (responseData.user) {
         
          this.user = {
            ...this.user,
            ...responseData.user, 
            projects: responseData.user.projects || [] 
          }
        } 
        

      } catch (error) {
        this.error = error.message || 'Failed to load user data'
        console.error('Fetch error:', error)
      } finally {
        this.isLoading = false
      }
    }
  },
  mounted() {
    this.fetchUserProfile()
  }
}
</script>

<style>
.hover-pointer {
  cursor: pointer;
}

.btn-purple {
  background-color: #6f42c1; /* Bootstrap's "purple" shade */
  color: white;
  border: 1px solid #6f42c1;
}

.btn-outline-purple {
  background-color: transparent;
  color: #6f42c1;
  border: 1px solid #6f42c1;
}

.btn-purple:hover,
.btn-outline-purple:hover {
  background-color: #5a32a3;
  color: white;
}
</style>