@extends('layouts.app')

@section('title', 'Code Playground')

@section('content')
    <!-- Coding GIF as background (optional, can be removed if in layout) -->
    <img src="https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExdGw1dHlzcno5bGVseTZnNXF2a20xa2c1OHU3YWUyd2ZpeDlnZnUxZCZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/26tn33aiTi1jkl6H6/giphy.gif" 
         alt="Coding Image" class="fixed inset-0 w-full h-full object-cover -z-10">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .split {
            display: flex;
            flex-direction: row;
            gap: 2rem;
            height: calc(100vh - 90px);
            margin-top: 0;
            padding-top: 90px; /* navbar height */
            box-sizing: border-box;
        }
        .editor, .preview {
            flex: 1 1 0;
            min-width: 0;
            max-width: 100%;
            padding: 2rem;
            overflow: auto;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            height: 100%;
        }
        .preview {
            background: rgba(20, 40, 50, 0.5);
            border-left: 2px solid #00ffae44;
            border-radius: 8px;
        }
        iframe#resultFrame {
            width: 100%;
            height: 100%;
            min-height: 300px;
            border: none;
            border-radius: 8px;
            background: #1a2a2f;
            flex: 1 1 0;
        }
        textarea {
            background: #1a2a2f;
            color: #d0f9c1;
            border: 1.5px solid #00ffae;
            border-radius: 8px;
            padding: 0.75rem;
            width: 100%;
            min-height: 100px;
            font-family: 'Fira Mono', 'Consolas', monospace;
            margin-bottom: 1rem;
            resize: vertical;
        }
        textarea:focus {
            outline: none;
            border-color: #00ffae;
            box-shadow: 0 0 8px #00ffae77;
            background: #223344;
        }
        button {
            background: #00ffae;
            color: #142832;
            font-weight: bold;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            border: none;
            box-shadow: 0 0 10px #00ffae77;
            transition: background 0.2s, color 0.2s;
            margin-top: 0.5rem;
        }
        button:hover {
            background: #00c98d;
            color: #fff;
        }
        .editor-label {
            color: #00ffae;
            margin-bottom: 0.25rem;
            font-weight: bold;
        }
        @media (max-width: 1100px) {
            .split {
                flex-direction: column;
                gap: 1.2rem;
                height: auto;
                padding-top: 90px;
            }
            .editor, .preview {
                max-width: 100vw;
                min-width: 0;
                padding: 1rem;
                border-left: none;
                border-radius: 8px;
                height: 45vh;
            }
        }
        @media (max-width: 700px) {
            .split {
                gap: 0.5rem;
                padding-top: 80px;
            }
            .editor, .preview {
                padding: 0.5rem;
                height: auto;
            }
        }
    </style>

    <div class="split">
        <!-- Code Editor -->
        <div class="editor glass neon-border mr-2">
            <div class="editor-label">HTML</div>
            <textarea id="htmlCode" placeholder="Write your HTML here...">&lt;h2&gt;Hello, world!&lt;/h2&gt;</textarea>
            <div class="editor-label">CSS</div>
            <textarea id="cssCode" placeholder="Write your CSS here...">h2 { color: #00ffae; text-align: center; }</textarea>
            <div class="editor-label">JavaScript</div>
            <textarea id="jsCode" placeholder="Write your JavaScript here...">console.log('Hello from JS!');</textarea>
            <br>
            <button onclick="runCode()">Run</button>
        </div>
        <!-- Preview -->
        <div class="preview glass neon-border ml-2">
            <iframe id="resultFrame" style="width:100%;height:100%;border:none;background:#1a2a2f;border-radius:8px;"></iframe>
        </div>
    </div>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        if(menuBtn && menu) {
            menuBtn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        function runCode() {
            const html = document.getElementById('htmlCode').value;
            const css = document.getElementById('cssCode').value;
            const js = document.getElementById('jsCode').value;
            const result = `
                ${html}
                <style>${css}</style>
                <script>${js}<\/script>
            `;
            const iframe = document.getElementById('resultFrame');
            iframe.srcdoc = result;
        }
        window.onload = runCode;
    </script>
@endsection