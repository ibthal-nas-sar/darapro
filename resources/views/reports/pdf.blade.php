\documentclass[a4paper,12pt]{article}
\usepackage[utf8]{inputenc}
\usepackage{geometry}
\geometry{a4paper, margin=1in}
\usepackage{amsmath}
\usepackage{graphicx}
\usepackage{fancyhdr}
\usepackage{lastpage}
\usepackage{arabxetex}
\usepackage{hyperref}
\usepackage{booktabs}
\usepackage{longtable}
\usepackage{array}
\usepackage[table]{xcolor}
\usepackage{colortbl}

% Configuring fonts
\usepackage{fontspec}
\setmainfont{Amiri} % Arabic font

% Header and footer setup
\pagestyle{fancy}
\fancyhf{}
\fancyhead[L]{\textarabic{تقرير ضرر}}
\fancyhead[R]{\thepage\ / \pageref{LastPage}}
\fancyfoot[C]{\textarabic{تم إعداد التقرير بواسطة نظام إدارة التقارير}}
\renewcommand{\headrulewidth}{0.4pt}
\renewcommand{\footrulewidth}{0.4pt}

\begin{document}

% Starting a new page for the report
\begin{arabtext}

% Title section
\begin{center}
    \textbf{\Large تقرير ضرر} \\
    \vspace{0.5cm}
    \textbf{رقم التقرير: \reportId} \\
    \vspace{0.5cm}
    \textbf{تاريخ التقرير: \today}
\end{center}

% Report details section
\section*{تفاصيل التقرير}
\begin{itemize}
    \item \textbf{الاسم الكامل:} \fullName
    \item \textbf{رقم الهوية:} \idNumber
    \item \textbf{رقم الهاتف:} \phoneNumber
    \item \textbf{العنوان:} \address
    \item \textbf{قطاع الضرر:} \category
    \item \textbf{شدة الضرر:} \severity
    \item \textbf{تاريخ الضرر:} \damageDate
    \item \textbf{الوصف:} \description
    \item \textbf{التكلفة المقدرة:} \estimatedCost\ \textarabic{دولار}
\end{itemize}

% Table of images or documents (if any)
\section*{المرفقات}
\begin{longtable}{|p{3cm}|p{8cm}|}
    \hline
    \rowcolor{gray!20}
    \textbf{النوع} & \textbf{الوصف} \\
    \hline
    \endhead
    \hline
    \multicolumn{2}{|r|}{\textit{المتابعة في الصفحة التالية}} \\
    \hline
    \endfoot
    \hline
    \endlastfoot
    \ifthenelse{\equal{\imageCount}{0}}{%
        لا توجد صور مرفقة
    }{%
        \includegraphics[width=8cm]{\imagePath} & صورة الضرر \\
        \hline
    }
    \ifthenelse{\equal{\docCount}{0}}{%
        لا توجد مستندات مرفقة
    }{%
        \href{\docPath}{\textarabic{تحميل المستند}} & مستند داعم \\
        \hline
    }
\end{longtable}

% Closing section
\section*{ملاحظات إضافية}
\additionalNotes

\end{arabtext}
\end{document}
