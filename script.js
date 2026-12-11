/**
 * script.js
 * Client-side helpers for the PHP Student Study Planner:
 * 1. Mobile navigation menu toggle
 * 2. Client-side validation for the Add Task form
 * 3. Delete confirmation dialog on View Tasks
 * 4. Live task status filtering and search
 */

document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initAddTaskValidation();
    initDeleteConfirmation();
    initTaskFilters();
});

function initMobileNav() {
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (!navToggle || !navLinks) {
        return;
    }

    navToggle.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
}

function initAddTaskValidation() {
    const form = document.getElementById('addTaskForm');
    const errorBox = document.getElementById('clientErrorBox');

    if (!form || !errorBox) {
        return;
    }

    form.addEventListener('submit', (event) => {
        const subjectInput = document.getElementById('subject');
        const titleInput = document.getElementById('title');
        const descInput = document.getElementById('description');
        const dateInput = document.getElementById('due_date');
        const priorityInput = document.getElementById('priority');

        const fields = [subjectInput, titleInput, descInput, dateInput, priorityInput];
        fields.forEach((field) => field.classList.remove('input-error'));

        const errors = [];

        if (subjectInput.value.trim() === '') {
            errors.push('Subject name is required.');
            subjectInput.classList.add('input-error');
        }
        if (titleInput.value.trim() === '') {
            errors.push('Task title is required.');
            titleInput.classList.add('input-error');
        }
        if (descInput.value.trim() === '') {
            errors.push('Description is required.');
            descInput.classList.add('input-error');
        }
        if (dateInput.value.trim() === '') {
            errors.push('Please select a due date.');
            dateInput.classList.add('input-error');
        }
        if (!['Low', 'Medium', 'High'].includes(priorityInput.value)) {
            errors.push('Please choose a valid priority level.');
            priorityInput.classList.add('input-error');
        }

        if (errors.length > 0) {
            event.preventDefault();
            showClientErrors(errorBox, errors);
        } else {
            errorBox.classList.add('hidden');
            errorBox.innerHTML = '';
        }
    });
}

function showClientErrors(container, errors) {
    container.innerHTML = '';

    const heading = document.createElement('strong');
    heading.textContent = 'Please fix the following errors:';
    container.appendChild(heading);

    const list = document.createElement('ul');
    errors.forEach((msg) => {
        const li = document.createElement('li');
        li.textContent = msg;
        list.appendChild(li);
    });

    container.appendChild(list);
    container.classList.remove('hidden');
}

function initDeleteConfirmation() {
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const confirmed = window.confirm(
                'Are you sure you want to delete this study task?'
            );
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
}

function initTaskFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('taskSearch');
    const taskRows = document.querySelectorAll('.task-row');
    const emptyMsg = document.getElementById('noFilterResults');

    if (taskRows.length === 0) {
        return;
    }

    let activeStatus = 'all';

    function applyFilters() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        taskRows.forEach((row) => {
            const rowStatus = row.getAttribute('data-status') || '';
            const rowSearchText = row.getAttribute('data-search') || '';

            const matchesStatus =
                activeStatus === 'all' || rowStatus === activeStatus;
            const matchesSearch =
                query === '' || rowSearchText.includes(query);

            if (matchesStatus && matchesSearch) {
                row.style.display = '';
                visibleCount += 1;
            } else {
                row.style.display = 'none';
            }
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('hidden', visibleCount > 0);
        }
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            filterButtons.forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');
            activeStatus = button.getAttribute('data-filter') || 'all';
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
}
