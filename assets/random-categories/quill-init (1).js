// =============================================
// ==      INITIALIZE QUILLJS EDITOR          ==
// =============================================

// 1. Define the toolbar options for a clean, blog-focused interface
const toolbarOptions = [
  [{ 'header': [2, 3, false] }], // Use H2 and H3 for headings
  ['bold', 'italic', 'underline', 'link'],
  [{ 'list': 'ordered'}, { 'list': 'bullet' }],
  ['blockquote', 'code-block'],
  ['clean'] // Button to remove all formatting
];

// 2. Create a new Quill editor instance
const quill = new Quill('#editor-container', {
  modules: {
    toolbar: toolbarOptions
  },
  theme: 'snow', // 'snow' is the standard clean theme
  placeholder: 'Start writing your amazing blog post here...'
});

// 3. Find the form and the hidden textarea
const form = document.querySelector('#article-form');
const contentInput = document.querySelector('#article_content');

// 4. CRITICAL STEP: Before the form is submitted...
form.addEventListener('submit', function(e) {
  // ...copy the HTML content from the Quill editor into the hidden textarea.
  contentInput.value = quill.root.innerHTML;
});