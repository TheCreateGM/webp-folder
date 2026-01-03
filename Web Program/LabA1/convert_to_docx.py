from docx import Document
from docx.shared import Pt
from docx.enum.text import WD_PARAGRAPH_ALIGNMENT
import markdown
from bs4 import BeautifulSoup

def convert_markdown_to_docx(md_file, docx_file):
    # Read the markdown file
    with open(md_file, 'r', encoding='utf-8') as f:
        md_text = f.read()
    
    # Convert markdown to HTML
    html = markdown.markdown(md_text)
    
    # Create a new Document
    doc = Document()
    
    # Set default font
    style = doc.styles['Normal']
    font = style.font
    font.name = 'Arial'
    font.size = Pt(11)
    
    # Add title
    title = doc.add_heading('HTML Forms - Lab A1', level=1)
    title.alignment = WD_PARAGRAPH_ALIGNMENT.CENTER
    
    # Parse HTML and add to document
    soup = BeautifulSoup(html, 'html.parser')
    
    for element in soup.find_all(['h1', 'h2', 'h3', 'p', 'pre', 'ul', 'ol', 'li']):
        if element.name in ['h1', 'h2', 'h3']:
            level = int(element.name[1])
            heading = doc.add_heading(level=level-1)
            heading.add_run(element.get_text())
        elif element.name == 'pre':
            # Handle code blocks
            code = element.get_text()
            para = doc.add_paragraph()
            para.add_run(code).font.name = 'Courier New'
        elif element.name in ['ul', 'ol']:
            # Handle lists
            for li in element.find_all('li', recursive=False):
                doc.add_paragraph(li.get_text(), style='List Bullet' if element.name == 'ul' else 'List Number')
        else:
            # Handle regular paragraphs
            doc.add_paragraph(element.get_text())
    
    # Save the document
    doc.save(docx_file)
    print(f"Successfully converted {md_file} to {docx_file}")

if __name__ == "__main__":
    input_file = 'README.md'
    output_file = 'HTML_Forms_LabA1.docx'
    convert_markdown_to_docx(input_file, output_file)
