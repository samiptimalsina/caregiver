import { registerComponent } from '@utils/registerComponent';

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
}[character]));

export default (editor, { folderName, fileName }) => {
    registerComponent({
        editor,
        name: fileName,
        category: folderName,
        media: '<i class="fas fa-briefcase"></i>',
        model: {
            defaults: {
                tagName: 'section',
                attributes: { class: 'career-jobs-area section-py-120' },
                traits: [
                    { name: 'subtitle', label: 'Subtitle', type: 'text', changeProp: true },
                    { name: 'title', label: 'Title', type: 'text', changeProp: true },
                    { name: 'description', label: 'Description', type: 'textarea', changeProp: true },
                    { name: 'empty_text', label: 'Empty State Text', type: 'text', changeProp: true },
                    { name: 'apply_text', label: 'Apply Button Text', type: 'text', changeProp: true },
                    {
                        type: 'select',
                        name: 'layout',
                        label: 'Layout',
                        changeProp: true,
                        options: [
                            { value: 'card', name: 'Card Grid' },
                            { value: 'list', name: 'List' },
                        ],
                    },
                    {
                        type: 'accordion',
                        label: 'Job Posts',
                        name: 'jobs',
                        changeProp: true,
                        inputsConfig: [
                            { name: 'title', type: 'text', label: 'Job Title', default: 'Job title' },
                            { name: 'location', type: 'text', label: 'Location', default: 'Location' },
                            { name: 'employment_type', type: 'text', label: 'Employment Type', default: 'Employment type' },
                            { name: 'description', type: 'textarea', label: 'Description', default: 'Add a short description of this position.' },
                            { name: 'url', type: 'text', label: 'Application URL', default: '#' },
                        ],
                    },
                ],
                subtitle: 'Careers',
                title: 'Join Our Team',
                description: 'Explore current opportunities and find a role where you can make a difference.',
                empty_text: 'There are no current openings. Please check back soon.',
                apply_text: 'Apply Now',
                layout: 'card',
                jobs: [],
            },

            init() {
                this.on(
                    'change:subtitle change:title change:description change:empty_text change:apply_text change:layout change:jobs',
                    () => {
                        this.updateContent();
                        this.view.render();
                    }
                );
                this.updateContent();
            },

            updateContent() {
                const jobs = this.get('jobs') || [];
                const layout = this.get('layout') === 'list' ? 'list' : 'card';
                const jobCards = jobs.length
                    ? jobs.map((job) => layout === 'list'
                        ? `
                            <div class="col-12">
                                <article class="card border-0 shadow-sm">
                                    <div class="card-body p-4 d-md-flex align-items-md-center">
                                        <div class="me-md-4 mb-3 mb-md-0" style="min-width: 220px;">
                                            <h3 class="h4 mb-3">${escapeHtml(job.title)}</h3>
                                            <div class="d-flex flex-wrap gap-2">
                                                <span class="badge bg-light text-dark">${escapeHtml(job.location)}</span>
                                                <span class="badge bg-light text-dark">${escapeHtml(job.employment_type)}</span>
                                            </div>
                                        </div>
                                        <p class="flex-grow-1 px-md-4 mb-3 mb-md-0">${escapeHtml(job.description)}</p>
                                        <a class="btn btn-primary flex-shrink-0" href="${escapeHtml(job.url || '#')}">${escapeHtml(this.get('apply_text'))}</a>
                                    </div>
                                </article>
                            </div>
                        `
                        : `
                            <div class="col-md-6">
                                <article class="card h-100 border-0 shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="h4 mb-3">${escapeHtml(job.title)}</h3>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <span class="badge bg-light text-dark">${escapeHtml(job.location)}</span>
                                            <span class="badge bg-light text-dark">${escapeHtml(job.employment_type)}</span>
                                        </div>
                                        <p class="mb-4">${escapeHtml(job.description)}</p>
                                        <a class="btn btn-primary" href="${escapeHtml(job.url || '#')}">${escapeHtml(this.get('apply_text'))}</a>
                                    </div>
                                </article>
                            </div>
                        `).join('')
                    : `<div class="col-12"><p class="text-center mb-0">${escapeHtml(this.get('empty_text'))}</p></div>`;

                this.components(`
                    <div class="container">
                        <div class="row justify-content-center mb-5">
                            <div class="col-lg-8 text-center">
                                <span class="sub-title">${escapeHtml(this.get('subtitle'))}</span>
                                <h2 class="title">${escapeHtml(this.get('title'))}</h2>
                                <p>${escapeHtml(this.get('description'))}</p>
                            </div>
                        </div>
                        <div class="row g-4">${jobCards}</div>
                    </div>
                `);
                this.applyRules(this, true);
            },

            applyRules(component, root = false) {
                component.set({
                    editable: false,
                    draggable: root,
                    droppable: false,
                    copyable: root,
                    selectable: root,
                });
                component.components().forEach((child) => this.applyRules(child));
            },
        },
    });
};
