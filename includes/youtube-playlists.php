<?php
/**
 * Curated YouTube Channel Playlists (@engineermukeshsahu)
 * MukeshSahu Platform
 */

declare(strict_types=1);

define('MUKESH_YOUTUBE_CHANNEL_URL', 'https://www.youtube.com/@engineermukeshsahu');

/**
 * Available playlist categories for filtering
 */
function get_youtube_playlist_categories(): array
{
    return [
        'AI & Tech'         => ['icon' => 'fa-robot', 'color' => 'purple'],
        'Coding & Projects' => ['icon' => 'fa-code', 'color' => 'blue'],
        'IT Jobs & Career'  => ['icon' => 'fa-briefcase', 'color' => 'green'],
        'NIMCET & MCA'      => ['icon' => 'fa-graduation-cap', 'color' => 'orange'],
        'Campus & Vlogs'    => ['icon' => 'fa-video', 'color' => 'blue'],
    ];
}

/**
 * Complete dataset of playlists from https://www.youtube.com/@engineermukeshsahu/playlists
 */
function get_all_youtube_playlists_data(): array
{
    return array (
  0 => 
  array (
    'id' => 'PLPjOHg-oHsUcS2cu-IBNq-yC9vHFn4cW_',
    'title' => 'Ai Lab',
    'category' => 'AI & Tech',
    'featured' => true,
    'description' => 'Hands-on AI model comparisons (ChatGPT vs Grok vs Gemini), Nano Banana AI reviews, and deep dives into modern AI productivity platforms.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcS2cu-IBNq-yC9vHFn4cW_',
    'thumbnail' => 'https://i.ytimg.com/vi/Un3XDueh5v8/hqdefault.jpg',
    'video_count' => 4,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'Un3XDueh5v8',
        'title' => 'ChatGPT vs. Grok vs. Gemini: The AI Model Comparison #chatgpt#grokai #geminiai  #aicomparison',
        'duration' => '3:32',
        'published' => '2025-10-11',
        'thumbnail' => 'https://i.ytimg.com/vi/Un3XDueh5v8/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'NZml5fo8V9c',
        'title' => 'Nano Banana AI – Smart, Simple, and Superfast #nanoai #aitools #artificialintelligence',
        'duration' => '4:06',
        'published' => '2025-09-04',
        'thumbnail' => 'https://i.ytimg.com/vi/NZml5fo8V9c/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'Xcnfw_WW370',
        'title' => 'Testing Dhruv Rathee Ai Fiesta',
        'duration' => '3:16',
        'published' => '2025-08-22',
        'thumbnail' => 'https://i.ytimg.com/vi/Xcnfw_WW370/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'xaw7o3YOnQk',
        'title' => 'Dhruv Rathee Ai FIESTA FEATURES Smackdown!',
        'duration' => '5:06',
        'published' => '2025-08-22',
        'thumbnail' => 'https://i.ytimg.com/vi/xaw7o3YOnQk/mqdefault.jpg',
      ),
    ),
  ),
  1 => 
  array (
    'id' => 'PLPjOHg-oHsUfRFF7pDwQXlIdCm8BpybyX',
    'title' => 'AI REVOLUTION',
    'category' => 'AI & Tech',
    'featured' => false,
    'description' => 'Exploring breakthrough AI innovations including Devin AI, Microsoft Copilot, OpenAI Sora, Neuralink, and the top AI tools empowering students.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUfRFF7pDwQXlIdCm8BpybyX',
    'thumbnail' => 'https://i.ytimg.com/vi/u78lhSmkKoM/hqdefault.jpg',
    'video_count' => 8,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'u78lhSmkKoM',
        'title' => 'Meet Devin AI  #devinai  #ai',
        'duration' => '0:56',
        'published' => '2024-04-12',
        'thumbnail' => 'https://i.ytimg.com/vi/u78lhSmkKoM/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'XdTeOuovjVI',
        'title' => 'ChatGPT - The Future of AI Communication #ai #openai #chatgpt',
        'duration' => '0:53',
        'published' => '2024-04-13',
        'thumbnail' => 'https://i.ytimg.com/vi/XdTeOuovjVI/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => '_Flif0IGOFQ',
        'title' => 'Top 5 AI Platforms Empowering Students 2024  #ai #openai #freshers #jobs',
        'duration' => '2:21',
        'published' => '2024-04-15',
        'thumbnail' => 'https://i.ytimg.com/vi/_Flif0IGOFQ/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => '0ocoQpQiVXk',
        'title' => 'Neuralink Unveiled  #ai #openai #neuralink #neuralnetworks',
        'duration' => '1:02',
        'published' => '2024-04-16',
        'thumbnail' => 'https://i.ytimg.com/vi/0ocoQpQiVXk/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => 'hzQbcDN-XWk',
        'title' => 'Unveiling Aperture v4 - The Art Revolution  #ai #openai #lexica',
        'duration' => '0:21',
        'published' => '2024-04-17',
        'thumbnail' => 'https://i.ytimg.com/vi/hzQbcDN-XWk/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => 'BzTr8JBglBc',
        'title' => 'Unleashing the Power of Microsoft Copilot  #ai #copilot',
        'duration' => '0:55',
        'published' => '2024-04-22',
        'thumbnail' => 'https://i.ytimg.com/vi/BzTr8JBglBc/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => 'cgu3zjHQZ-Y',
        'title' => 'What is Blockchain ? #ai #technology #blockchain',
        'duration' => '0:31',
        'published' => '2024-04-27',
        'thumbnail' => 'https://i.ytimg.com/vi/cgu3zjHQZ-Y/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => 'Fhqyv9iloW8',
        'title' => 'Unveiling Sora - Open AI\'s Revolutionary 2024  #openai #ai #sora #freshers #mcajobs2022 #itjobs',
        'duration' => '1:19',
        'published' => '2024-05-04',
        'thumbnail' => 'https://i.ytimg.com/vi/Fhqyv9iloW8/mqdefault.jpg',
      ),
    ),
  ),
  2 => 
  array (
    'id' => 'PLPjOHg-oHsUcYtzSGtCXSweU21mPFqbZs',
    'title' => 'My Projects',
    'category' => 'Coding & Projects',
    'featured' => true,
    'description' => 'Real-world web development and analytics projects: Power BI Call Center & Sales dashboards, WordPress event apps, and Tours & Travel websites.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcYtzSGtCXSweU21mPFqbZs',
    'thumbnail' => 'https://i.ytimg.com/vi/M1_SUWGlKTE/hqdefault.jpg',
    'video_count' => 5,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'M1_SUWGlKTE',
        'title' => 'Made an event registration website in wordpress #wordpress ... Contact me on mukeshsahurkl1@gmail',
        'duration' => '5:06',
        'published' => '2025-11-09',
        'thumbnail' => 'https://i.ytimg.com/vi/M1_SUWGlKTE/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'iWeHR1iVl0c',
        'title' => 'Which is better hostinger or GoDaddy ? #hostingeracademy #hosting ',
        'duration' => '2:09',
        'published' => '2025-11-01',
        'thumbnail' => 'https://i.ytimg.com/vi/iWeHR1iVl0c/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'SxpZ1nseG34',
        'title' => 'Just made Tours & Travel Website  #toursandtravelwebsite #travelbookingsite #tourismwebsitedesign',
        'duration' => '4:29',
        'published' => '2025-10-29',
        'thumbnail' => 'https://i.ytimg.com/vi/SxpZ1nseG34/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'KfWXynswpZI',
        'title' => 'Call Center Dashboard I created using Power BI #powerbi #dataanalytics #datascience',
        'duration' => '2:26',
        'published' => '2025-01-29',
        'thumbnail' => 'https://i.ytimg.com/vi/KfWXynswpZI/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => '2eu3iPUA4A4',
        'title' => 'Sales Dashboard Report Using PowerBI',
        'duration' => '1:35',
        'published' => '2024-11-28',
        'thumbnail' => 'https://i.ytimg.com/vi/2eu3iPUA4A4/mqdefault.jpg',
      ),
    ),
  ),
  3 => 
  array (
    'id' => 'PLPjOHg-oHsUfRqxQ4v-38UnwRrUoYtqqN',
    'title' => 'C PROGRAMS',
    'category' => 'Coding & Projects',
    'featured' => true,
    'description' => 'Step-by-step C programming tutorials from Hello World and pattern printing to user input, data types, and arithmetic computations.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUfRqxQ4v-38UnwRrUoYtqqN',
    'thumbnail' => 'https://i.ytimg.com/vi/_RqzTujX3-I/hqdefault.jpg',
    'video_count' => 9,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => '_RqzTujX3-I',
        'title' => 'p1- writing a simple hello world program in C language',
        'duration' => '4:33',
        'published' => '2022-04-19',
        'thumbnail' => 'https://i.ytimg.com/vi/_RqzTujX3-I/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'UhU33Ix5Plk',
        'title' => 'p2-wap to write your name in bold letters ...',
        'duration' => '1:41',
        'published' => '2022-04-19',
        'thumbnail' => 'https://i.ytimg.com/vi/UhU33Ix5Plk/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'nFWQGqEa9Vs',
        'title' => 'p3-wap to display your name,age,address in separate lines..',
        'duration' => '6:46',
        'published' => '2022-04-20',
        'thumbnail' => 'https://i.ytimg.com/vi/nFWQGqEa9Vs/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'nEgkim4GqyU',
        'title' => 'p4-wap to display simple star pattern triangle',
        'duration' => '2:57',
        'published' => '2022-04-20',
        'thumbnail' => 'https://i.ytimg.com/vi/nEgkim4GqyU/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => '2Tt0tipTr94',
        'title' => 'p5-wap to make a simple biodata in c',
        'duration' => '3:14',
        'published' => '2022-04-20',
        'thumbnail' => 'https://i.ytimg.com/vi/2Tt0tipTr94/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => 'T5wREDeV9Mg',
        'title' => 'p6-wap to print any integer ,character,floating number and print on the screen.',
        'duration' => '4:06',
        'published' => '2022-04-21',
        'thumbnail' => 'https://i.ytimg.com/vi/T5wREDeV9Mg/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => '2NgJjedexdw',
        'title' => 'p7-wap to calculate the area and perimeter of the rectangle.',
        'duration' => '3:57',
        'published' => '2022-04-21',
        'thumbnail' => 'https://i.ytimg.com/vi/2NgJjedexdw/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => 'h1TLaryj5yg',
        'title' => 'p8-wap to calculate the area and perimeter of the rectangle by taking input from the user',
        'duration' => '3:54',
        'published' => '2022-04-21',
        'thumbnail' => 'https://i.ytimg.com/vi/h1TLaryj5yg/mqdefault.jpg',
      ),
      8 => 
      array (
        'videoId' => 'ZJboI7OyTus',
        'title' => 'p9-wap to enter two numbers and find their sum,diff,avg,mod,div',
        'duration' => '6:50',
        'published' => '2022-04-21',
        'thumbnail' => 'https://i.ytimg.com/vi/ZJboI7OyTus/mqdefault.jpg',
      ),
    ),
  ),
  4 => 
  array (
    'id' => 'PLPjOHg-oHsUcOkBmgVfIqES9qLxU9fjYD',
    'title' => 'IT JOBS',
    'category' => 'IT Jobs & Career',
    'featured' => true,
    'description' => 'Latest IT job alerts, off-campus hiring drives at Cognizant, Infosys, Accenture, Deloitte, Cisco, Salesforce, Tech Mahindra, and career openings.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcOkBmgVfIqES9qLxU9fjYD',
    'thumbnail' => 'https://i.ytimg.com/vi/_JtPkGAiQyA/hqdefault.jpg',
    'video_count' => 42,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => '_JtPkGAiQyA',
        'title' => 'Cognizant Biggest Drive BPO #2026 #itjobs #cognizantoffcampusdrive',
        'duration' => '0:11',
        'published' => '2026-07-28',
        'thumbnail' => 'https://i.ytimg.com/vi/_JtPkGAiQyA/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'QR4fqabwVH0',
        'title' => 'Infosys New Off Campus Hiring #infosys #itjobs #itjobs2026 #itjobsindia',
        'duration' => '0:11',
        'published' => '2026-07-27',
        'thumbnail' => 'https://i.ytimg.com/vi/QR4fqabwVH0/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'xupDlVopHlY',
        'title' => 'Tech Mahindra New Big Hiring #technology #techmahindrarecruitment #freshersjobs',
        'duration' => '0:11',
        'published' => '2026-07-26',
        'thumbnail' => 'https://i.ytimg.com/vi/xupDlVopHlY/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'UTMTmP368Io',
        'title' => 'Accenture New Off Campus Drive #itjobs #itjobsindia #accenture',
        'duration' => '0:11',
        'published' => '2026-07-18',
        'thumbnail' => 'https://i.ytimg.com/vi/UTMTmP368Io/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => 'QGXpwSsZSz8',
        'title' => 'Binmile Off Campus Hiring 2026 #itjobs #itjobsforfreshers #mca',
        'duration' => '0:11',
        'published' => '2026-07-17',
        'thumbnail' => 'https://i.ytimg.com/vi/QGXpwSsZSz8/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => '8FO8orjNiKM',
        'title' => 'Recruit CRM New Hiring Drive 2026 #itjobs2026 #itjobfreshers',
        'duration' => '0:11',
        'published' => '2026-07-16',
        'thumbnail' => 'https://i.ytimg.com/vi/8FO8orjNiKM/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => '-CkQSrkr3Js',
        'title' => 'MyAnatomy New Hiring Drive 2026 #itjobs2026 #myanatomy #itjobsindia',
        'duration' => '0:11',
        'published' => '2026-07-14',
        'thumbnail' => 'https://i.ytimg.com/vi/-CkQSrkr3Js/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => 'D3-iSxe0ZFE',
        'title' => 'Tata New Big Hiring Drive 2026 #india #itjobs #tata',
        'duration' => '0:11',
        'published' => '2026-07-13',
        'thumbnail' => 'https://i.ytimg.com/vi/D3-iSxe0ZFE/mqdefault.jpg',
      ),
      8 => 
      array (
        'videoId' => 'ou7-eanKrwc',
        'title' => 'Deloitte New Big Off Campus Hiring 2026 #itjobs2026 #itjobs #delloite',
        'duration' => '0:11',
        'published' => '2026-07-12',
        'thumbnail' => 'https://i.ytimg.com/vi/ou7-eanKrwc/mqdefault.jpg',
      ),
      9 => 
      array (
        'videoId' => '1zVCbj5yU-o',
        'title' => 'Moglix Off Campus Hiring 2025 / 2026 Batch #itjobs #itjobs2026 #itjobsindia',
        'duration' => '0:11',
        'published' => '2026-07-11',
        'thumbnail' => 'https://i.ytimg.com/vi/1zVCbj5yU-o/mqdefault.jpg',
      ),
      10 => 
      array (
        'videoId' => 'z6iLDInAfHM',
        'title' => 'Salesforce New Big Off Campus Hiring #salesforce #itjobs #itjobs2026 #itjobsindia',
        'duration' => '0:11',
        'published' => '2026-07-11',
        'thumbnail' => 'https://i.ytimg.com/vi/z6iLDInAfHM/mqdefault.jpg',
      ),
      11 => 
      array (
        'videoId' => 'RazGZBjVpOk',
        'title' => 'Cisco New Off Campus Drive #cisco #itjobs #itjobs2026',
        'duration' => '0:11',
        'published' => '2026-07-11',
        'thumbnail' => 'https://i.ytimg.com/vi/RazGZBjVpOk/mqdefault.jpg',
      ),
      12 => 
      array (
        'videoId' => 'AosqxlmFGSU',
        'title' => 'IndiaMART New Hiring Drive | Associate Engineer/Intern #itjobs #indiamartjobs',
        'duration' => '0:11',
        'published' => '2026-07-07',
        'thumbnail' => 'https://i.ytimg.com/vi/AosqxlmFGSU/mqdefault.jpg',
      ),
      13 => 
      array (
        'videoId' => 'DPDrdVs_fdA',
        'title' => 'IBPS SO IT OFFICER 2026 #itjobs #ibps #jobs #ibps_it',
        'duration' => '0:11',
        'published' => '2026-07-03',
        'thumbnail' => 'https://i.ytimg.com/vi/DPDrdVs_fdA/mqdefault.jpg',
      ),
      14 => 
      array (
        'videoId' => 'fgb1y5ja5Dg',
        'title' => 'Tech Mahindra New Hiring Drive For Support #itjobs #jobs #techmahindrarecruitment',
        'duration' => '0:11',
        'published' => '2026-06-24',
        'thumbnail' => 'https://i.ytimg.com/vi/fgb1y5ja5Dg/mqdefault.jpg',
      ),
      15 => 
      array (
        'videoId' => 'mBGG8Jk7I90',
        'title' => 'Capco New Off Campus Hiring #itjobs #Capcojob #recruitment',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/mBGG8Jk7I90/mqdefault.jpg',
      ),
      16 => 
      array (
        'videoId' => 'hPYnRTQOVS0',
        'title' => 'LG Soft Off Campus Drive AI Engineer #itjobs #lg #bangalorejobs',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/hPYnRTQOVS0/mqdefault.jpg',
      ),
      17 => 
      array (
        'videoId' => 'dk8LlnTP-9M',
        'title' => 'Hexaware Off Campus Drive – Gen AI Developers #itjobs #hexaware #jobs',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/dk8LlnTP-9M/mqdefault.jpg',
      ),
      18 => 
      array (
        'videoId' => 'KjKkpT9Ykf8',
        'title' => 'Thoughtworks Off Campus Hiring #itjobs #thoughtworks #jobs #it',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/KjKkpT9Ykf8/mqdefault.jpg',
      ),
      19 => 
      array (
        'videoId' => 'I9F06mDXuWc',
        'title' => 'BSNL JTO Recruitment 2026: Apply Online for 100 Posts #itjobs #bsnl',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/I9F06mDXuWc/mqdefault.jpg',
      ),
      20 => 
      array (
        'videoId' => 'z1igfhixrxI',
        'title' => 'Tech Mahindra New Hiring – International Customer Support  #itjobs #techmahindrarecruitment',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/z1igfhixrxI/mqdefault.jpg',
      ),
      21 => 
      array (
        'videoId' => 'CWrLWGIcU2A',
        'title' => 'Deloitte New Off Campus Hiring Drive – Associate Analyst',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/CWrLWGIcU2A/mqdefault.jpg',
      ),
      22 => 
      array (
        'videoId' => 'be7NZSTaiGg',
        'title' => 'Sopra Steria Off Campus Hiring #itjobs #soprasteria #placement',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/be7NZSTaiGg/mqdefault.jpg',
      ),
      23 => 
      array (
        'videoId' => 'XmSpPWazkZs',
        'title' => 'IBM Off Campus Drive – Customer Success Engineer Intern  #itjobs #ibm #ibmjobs',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/XmSpPWazkZs/mqdefault.jpg',
      ),
      24 => 
      array (
        'videoId' => 'YBFp1r_VcHE',
        'title' => 'Micron Hiring Drive – Pool Campus Drive 2026 – BE/BTech Opportunities #itjobs #placement',
        'duration' => '0:11',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/YBFp1r_VcHE/mqdefault.jpg',
      ),
      25 => 
      array (
        'videoId' => '8yxS64F5XLM',
        'title' => 'Superset New Off Campus Hiring –  BPO | Voice & Non-voice Process #itjobs #bpo #voiceprocesssjobs',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/8yxS64F5XLM/mqdefault.jpg',
      ),
      26 => 
      array (
        'videoId' => '7J_S0dwHicA',
        'title' => 'AutoRABIT New Hiring Drive – Software Engineering Intern – Java Role #itjobs #jobs #javajobs',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/7J_S0dwHicA/mqdefault.jpg',
      ),
      27 => 
      array (
        'videoId' => 'hiZe4iHD16s',
        'title' => 'Infosys EdgeVerve Hiring Drive – Systems Engineer Role  #itjobs #jobs #infosys',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/hiZe4iHD16s/mqdefault.jpg',
      ),
      28 => 
      array (
        'videoId' => '6ftMIXiB5Yc',
        'title' => '\'AI impact on Indians abroad highest\': Meta layoffs  #layoffs #facebook #meta #metalayoffs',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/6ftMIXiB5Yc/mqdefault.jpg',
      ),
      29 => 
      array (
        'videoId' => 'o5DIC9LwmB8',
        'title' => 'Heizen Off Campus Hiring – Associate Software Engineer Role #itjobs #jobs #mcaeducation4all',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/o5DIC9LwmB8/mqdefault.jpg',
      ),
      30 => 
      array (
        'videoId' => 'F_FE6evhEHg',
        'title' => 'Deloitte Hiring Drive 2026 #itjobs #jobs #delloite',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/F_FE6evhEHg/mqdefault.jpg',
      ),
      31 => 
      array (
        'videoId' => '5FbRMAauBM8',
        'title' => 'Cognizant New Off Campus Hiring  #cognizantoffcampusdrive #itjobs #jobs',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/5FbRMAauBM8/mqdefault.jpg',
      ),
      32 => 
      array (
        'videoId' => 'MHb1m6XcIUY',
        'title' => 'Cognizant New Big Hiring Drive – 2027 #cognizantoffcampusdrive #itjobs #jobs',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/MHb1m6XcIUY/mqdefault.jpg',
      ),
      33 => 
      array (
        'videoId' => 'qGTvQrH926o',
        'title' => 'TCS hiring 2027 batch #tcs #itjobs #india',
        'duration' => '0:08',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/qGTvQrH926o/mqdefault.jpg',
      ),
      34 => 
      array (
        'videoId' => 'Z0mFgX4ps_M',
        'title' => 'Cisco New Off Campus Hiring – Multiple Job Opportunities #itjobs #ciscojobs #jobs',
        'duration' => '0:07',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/Z0mFgX4ps_M/mqdefault.jpg',
      ),
      35 => 
      array (
        'videoId' => '2sqHazSFLSw',
        'title' => 'HCLTech New Off Campus Hiring  | Batch 2024/2025 | Graduate Trainee #job #hcltechnologies  #bbsr',
        'duration' => '0:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/2sqHazSFLSw/mqdefault.jpg',
      ),
      36 => 
      array (
        'videoId' => '5Sq2booTgFc',
        'title' => 'Todays latest Job Updates for freshers and experienced both',
        'duration' => '2:39',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/5Sq2booTgFc/mqdefault.jpg',
      ),
      37 => 
      array (
        'videoId' => 'IW7FV_VMps4',
        'title' => 'Associate Support Engineer Opportunity at Infinite | Bengaluru | Apply Now!',
        'duration' => '2:50',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/IW7FV_VMps4/mqdefault.jpg',
      ),
      38 => 
      array (
        'videoId' => 'osNyi-fGsW0',
        'title' => 'L&T Graduate Engineer Trainee Hiring Drive 2025',
        'duration' => '3:13',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/osNyi-fGsW0/mqdefault.jpg',
      ),
      39 => 
      array (
        'videoId' => 'jxMfhJhSWdw',
        'title' => 'HCL Biggest Off Campus Drive 2025',
        'duration' => '2:45',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/jxMfhJhSWdw/mqdefault.jpg',
      ),
      40 => 
      array (
        'videoId' => 'hJXYDfNa1Ho',
        'title' => 'Mahindra Ignitor 2025',
        'duration' => '2:38',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/hJXYDfNa1Ho/mqdefault.jpg',
      ),
      41 => 
      array (
        'videoId' => 'GAsX64wfiwQ',
        'title' => 'WIPRO ELITE NEW HIRING : PROJECT ENGINEER FOR 2023 & 2024 BATCHES  #wipro #wiproelite #itjobs',
        'duration' => '4:36',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/GAsX64wfiwQ/mqdefault.jpg',
      ),
    ),
  ),
  5 => 
  array (
    'id' => 'PLPjOHg-oHsUfUIYod1xk7Nhng3qu7H1bM',
    'title' => 'SDE EXPERIENCE',
    'category' => 'IT Jobs & Career',
    'featured' => false,
    'description' => 'Inside insights into what Software Development Engineers (SDEs) actually work on day-to-day inside IT companies.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUfUIYod1xk7Nhng3qu7H1bM',
    'thumbnail' => 'https://i.ytimg.com/vi/xwdPIVwuv7c/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'xwdPIVwuv7c',
        'title' => 'What do Software developer do in a company?',
        'duration' => '7:23',
        'published' => '2023-10-30',
        'thumbnail' => 'https://i.ytimg.com/vi/xwdPIVwuv7c/mqdefault.jpg',
      ),
    ),
  ),
  6 => 
  array (
    'id' => 'PLPjOHg-oHsUcqXEfHHLrfVRm8BgxdgrbY',
    'title' => 'IMPORTANT UPDATES',
    'category' => 'IT Jobs & Career',
    'featured' => false,
    'description' => 'Crucial tech career advice, including choosing the right programming language for cracking technical interviews.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcqXEfHHLrfVRm8BgxdgrbY',
    'thumbnail' => 'https://i.ytimg.com/vi/GoYyI-XpeFo/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'GoYyI-XpeFo',
        'title' => 'Which programming language should you choose for cracking interview?',
        'duration' => '1:02',
        'published' => '2023-12-12',
        'thumbnail' => 'https://i.ytimg.com/vi/GoYyI-XpeFo/mqdefault.jpg',
      ),
    ),
  ),
  7 => 
  array (
    'id' => 'PLPjOHg-oHsUdXmPlTgeMGDU3hkfRPbjJg',
    'title' => 'Tech News',
    'category' => 'AI & Tech',
    'featured' => false,
    'description' => 'Latest technology industry news, AI impact updates, and major enterprise engineering shifts.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUdXmPlTgeMGDU3hkfRPbjJg',
    'thumbnail' => 'https://i.ytimg.com/vi/WvrGUV4dWL0/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'WvrGUV4dWL0',
        'title' => '9,000 नौकरियां गईं! Microsoft Layoffs 2025',
        'duration' => '0:58',
        'published' => '2025-08-06',
        'thumbnail' => 'https://i.ytimg.com/vi/WvrGUV4dWL0/mqdefault.jpg',
      ),
    ),
  ),
  8 => 
  array (
    'id' => 'PLPjOHg-oHsUdCmviRBufKUn8CNgfA9c8m',
    'title' => 'NIMCET COMPUTER',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Comprehensive Computer Awareness lectures for NIMCET & MCA entrances covering Boolean Algebra, Logic Gates, and Number Systems.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUdCmviRBufKUn8CNgfA9c8m',
    'thumbnail' => 'https://i.ytimg.com/vi/mZ65YpcACk4/hqdefault.jpg',
    'video_count' => 5,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'mZ65YpcACk4',
        'title' => 'Boolean Algebra • Computer | NIMCET & MCA ENTRANCES',
        'duration' => '45:53',
        'published' => '2021-03-29',
        'thumbnail' => 'https://i.ytimg.com/vi/mZ65YpcACk4/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => '0zPtyHzMZ_g',
        'title' => 'NIMCET 2020 - Computer question pattern',
        'duration' => '8:08',
        'published' => '2021-03-27',
        'thumbnail' => 'https://i.ytimg.com/vi/0zPtyHzMZ_g/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'h29G7eAKWEI',
        'title' => 'Logic Gates • Computer | NIMCET',
        'duration' => '49:41',
        'published' => '2021-03-29',
        'thumbnail' => 'https://i.ytimg.com/vi/h29G7eAKWEI/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'dlaJc_piSoU',
        'title' => 'Nimcet 2020 - Computer Awarness (Q&A)',
        'duration' => '32:46',
        'published' => '2021-03-28',
        'thumbnail' => 'https://i.ytimg.com/vi/dlaJc_piSoU/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => 'aZOWPXPBGXc',
        'title' => 'Number System | Computer | NIMCET',
        'duration' => '46:35',
        'published' => '2021-03-28',
        'thumbnail' => 'https://i.ytimg.com/vi/aZOWPXPBGXc/mqdefault.jpg',
      ),
    ),
  ),
  9 => 
  array (
    'id' => 'PLPjOHg-oHsUcFU06JV_LMsmbCXnLuBu5s',
    'title' => 'NIMCET REASONING',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => '32 targeted lectures covering Reasoning & Quantitative Aptitude: Number Series, Puzzles, Seating Arrangement, Blood Relations, and Syllogism.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcFU06JV_LMsmbCXnLuBu5s',
    'thumbnail' => 'https://i.ytimg.com/vi/C4Epb1sQ7kU/hqdefault.jpg',
    'video_count' => 32,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'C4Epb1sQ7kU',
        'title' => 'Number Series | REASONING | NIMCET 2019',
        'duration' => '2:19',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/C4Epb1sQ7kU/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'GZPZ0TeuHv8',
        'title' => 'Number Series | REASONING | NIMCET  2019',
        'duration' => '3:45',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/GZPZ0TeuHv8/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'F_ddPaqAxns',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '12:29',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/F_ddPaqAxns/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'Lak9V2fFV0k',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '4:56',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/Lak9V2fFV0k/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => '8w7SV07YoUc',
        'title' => 'Seating Arrangement | REASONING | NIMCET 2019',
        'duration' => '12:30',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/8w7SV07YoUc/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => 'Zogc0SygkjQ',
        'title' => 'Blood Relation | REASONING | NIMCET 2019',
        'duration' => '7:22',
        'published' => '2021-03-23',
        'thumbnail' => 'https://i.ytimg.com/vi/Zogc0SygkjQ/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => 'u0_sw3SM6sI',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '6:03',
        'published' => '2021-03-22',
        'thumbnail' => 'https://i.ytimg.com/vi/u0_sw3SM6sI/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => '6L1exHuVdL4',
        'title' => 'Time, Speed & Distance | QUANT | REASONING',
        'duration' => '6:33',
        'published' => '2021-03-22',
        'thumbnail' => 'https://i.ytimg.com/vi/6L1exHuVdL4/mqdefault.jpg',
      ),
      8 => 
      array (
        'videoId' => 'HFalNZBEU7Y',
        'title' => 'Volume | QUANT | REASONING | NIMCET 2019',
        'duration' => '4:09',
        'published' => '2021-03-22',
        'thumbnail' => 'https://i.ytimg.com/vi/HFalNZBEU7Y/mqdefault.jpg',
      ),
      9 => 
      array (
        'videoId' => 'YbJDtTFT5rU',
        'title' => 'HCF & LCM | QUANT | REASONING | NIMCET 2019',
        'duration' => '5:47',
        'published' => '2021-03-22',
        'thumbnail' => 'https://i.ytimg.com/vi/YbJDtTFT5rU/mqdefault.jpg',
      ),
      10 => 
      array (
        'videoId' => 'wgZ7EYdlp50',
        'title' => 'HCF & LCM | QUANT | REASONING | NIMCET 2019',
        'duration' => '10:08',
        'published' => '2021-03-22',
        'thumbnail' => 'https://i.ytimg.com/vi/wgZ7EYdlp50/mqdefault.jpg',
      ),
      11 => 
      array (
        'videoId' => '_xKUlxsP-kU',
        'title' => 'Statement & Conclusion | REASONING | NIMCET 2019',
        'duration' => '4:47',
        'published' => '2021-03-20',
        'thumbnail' => 'https://i.ytimg.com/vi/_xKUlxsP-kU/mqdefault.jpg',
      ),
      12 => 
      array (
        'videoId' => 'HwCDKGgkmSU',
        'title' => 'Syllogism | REASONING | NIMCET 2019',
        'duration' => '4:39',
        'published' => '2021-03-20',
        'thumbnail' => 'https://i.ytimg.com/vi/HwCDKGgkmSU/mqdefault.jpg',
      ),
      13 => 
      array (
        'videoId' => 'vqLQRC269-I',
        'title' => 'Coding & Decoding | REASONING | NIMCET 2019',
        'duration' => '2:47',
        'published' => '2021-03-19',
        'thumbnail' => 'https://i.ytimg.com/vi/vqLQRC269-I/mqdefault.jpg',
      ),
      14 => 
      array (
        'videoId' => 'qRYFCmF4230',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '7:27',
        'published' => '2021-03-19',
        'thumbnail' => 'https://i.ytimg.com/vi/qRYFCmF4230/mqdefault.jpg',
      ),
      15 => 
      array (
        'videoId' => '0g_sIVMq80s',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '9:17',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/0g_sIVMq80s/mqdefault.jpg',
      ),
      16 => 
      array (
        'videoId' => '9joauNZAtmQ',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '4:39',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/9joauNZAtmQ/mqdefault.jpg',
      ),
      17 => 
      array (
        'videoId' => 'O5gIR5YIzo4',
        'title' => 'Puzzle | REASONING | NIMCET 2019',
        'duration' => '12:39',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/O5gIR5YIzo4/mqdefault.jpg',
      ),
      18 => 
      array (
        'videoId' => 'PY9VrFF9nqU',
        'title' => 'Blood Relation | REASONING | NIMCET 2019',
        'duration' => '11:36',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/PY9VrFF9nqU/mqdefault.jpg',
      ),
      19 => 
      array (
        'videoId' => 'uhOVi5altq8',
        'title' => 'Mixture | REASONING | NIMCET 2019',
        'duration' => '11:29',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/uhOVi5altq8/mqdefault.jpg',
      ),
      20 => 
      array (
        'videoId' => 'GROvJ2s78G8',
        'title' => 'odd one out | REASONING | NIMCET 2019',
        'duration' => '5:09',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/GROvJ2s78G8/mqdefault.jpg',
      ),
      21 => 
      array (
        'videoId' => '59pCvko6Y30',
        'title' => 'Puzzle | Nimcet 2019 | REASONING',
        'duration' => '5:07',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/59pCvko6Y30/mqdefault.jpg',
      ),
      22 => 
      array (
        'videoId' => '9cPjYCIaHI4',
        'title' => 'Statement & Conclusion | REASONING | NIMCET 2019',
        'duration' => '5:20',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/9cPjYCIaHI4/mqdefault.jpg',
      ),
      23 => 
      array (
        'videoId' => '8FV6tRpEN6k',
        'title' => 'Odd One Out | REASONING | NIMCET 2019',
        'duration' => '3:03',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/8FV6tRpEN6k/mqdefault.jpg',
      ),
      24 => 
      array (
        'videoId' => 'u4EH6Omk-OY',
        'title' => '1-Puzzle Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '4:18',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/u4EH6Omk-OY/mqdefault.jpg',
      ),
      25 => 
      array (
        'videoId' => '7W_qNM7INFI',
        'title' => '1-Direction Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '5:33',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/7W_qNM7INFI/mqdefault.jpg',
      ),
      26 => 
      array (
        'videoId' => 'g_udIBa5Lsg',
        'title' => '1 - Letter series  Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '2:15',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/g_udIBa5Lsg/mqdefault.jpg',
      ),
      27 => 
      array (
        'videoId' => 'vdXjzgGlcFk',
        'title' => '3-Odd One Out Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '3:17',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/vdXjzgGlcFk/mqdefault.jpg',
      ),
      28 => 
      array (
        'videoId' => 'WZR0q-BxZiI',
        'title' => '2 - Odd One Out Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '2:10',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/WZR0q-BxZiI/mqdefault.jpg',
      ),
      29 => 
      array (
        'videoId' => 'W-nAcEpeC0s',
        'title' => '1-Odd one out Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '3:06',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/W-nAcEpeC0s/mqdefault.jpg',
      ),
      30 => 
      array (
        'videoId' => 'zza__w3ZpOo',
        'title' => '2 - Coding & Decoding Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '4:24',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/zza__w3ZpOo/mqdefault.jpg',
      ),
      31 => 
      array (
        'videoId' => 'jrzcnhtJRQA',
        'title' => '1-Coding & Decoding Nimcet 2020 Q&A||REASONING||#education4all',
        'duration' => '3:27',
        'published' => '',
        'thumbnail' => 'https://i.ytimg.com/vi/jrzcnhtJRQA/mqdefault.jpg',
      ),
    ),
  ),
  10 => 
  array (
    'id' => 'PLPjOHg-oHsUcabx3d-ntIXto9siZolxXn',
    'title' => 'NIMCET ENGLISH',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'NIMCET English test pattern breakdown and solved previous year question paper walkthroughs.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcabx3d-ntIXto9siZolxXn',
    'thumbnail' => 'https://i.ytimg.com/vi/Wjtn2ZNAPiY/hqdefault.jpg',
    'video_count' => 8,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'Wjtn2ZNAPiY',
        'title' => 'English Part -2 | NIMCET 2019',
        'duration' => '16:56',
        'published' => '2021-03-24',
        'thumbnail' => 'https://i.ytimg.com/vi/Wjtn2ZNAPiY/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'r_sQUjNEEJg',
        'title' => 'English Part-1| NIMCET 2019',
        'duration' => '4:48',
        'published' => '2021-03-24',
        'thumbnail' => 'https://i.ytimg.com/vi/r_sQUjNEEJg/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'bIIAspE9otQ',
        'title' => '0 - Nimcet English Test Pattern || English || #education4all',
        'duration' => '3:07',
        'published' => '2021-03-09',
        'thumbnail' => 'https://i.ytimg.com/vi/bIIAspE9otQ/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'FJPjR-k-Q-I',
        'title' => '5 - Nimcet 2020 solved paper part-5||English||#education4all',
        'duration' => '5:43',
        'published' => '2021-03-09',
        'thumbnail' => 'https://i.ytimg.com/vi/FJPjR-k-Q-I/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => 'BJlYWS03fZI',
        'title' => '4 - Nimcet 2020 solved paper part-4||English||#education4all',
        'duration' => '4:26',
        'published' => '2021-03-09',
        'thumbnail' => 'https://i.ytimg.com/vi/BJlYWS03fZI/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => '16yBkEI2iUs',
        'title' => '3 - NIMCET 2020 Solved paper part-3||English||#education4all',
        'duration' => '3:34',
        'published' => '2021-03-09',
        'thumbnail' => 'https://i.ytimg.com/vi/16yBkEI2iUs/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => 'IpR8quQarXI',
        'title' => '2 - Nimcet 2020 solved paper part - 2 || English ||#education4all',
        'duration' => '3:48',
        'published' => '2021-03-08',
        'thumbnail' => 'https://i.ytimg.com/vi/IpR8quQarXI/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => '570QZmP12DM',
        'title' => '1 - Nimcet 2020 solved paper part-1||English||#education4all',
        'duration' => '3:59',
        'published' => '2021-03-08',
        'thumbnail' => 'https://i.ytimg.com/vi/570QZmP12DM/mqdefault.jpg',
      ),
    ),
  ),
  11 => 
  array (
    'id' => 'PLPjOHg-oHsUccgcH39TEOe1xoUkO76e7w',
    'title' => 'NIMCET MARKING SCHEME',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Complete strategy on NIMCET marking scheme, target scores out of 1000, and section-wise attempt planning for NIT admissions.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUccgcH39TEOe1xoUkO76e7w',
    'thumbnail' => 'https://i.ytimg.com/vi/EP8eeyxy8lc/hqdefault.jpg',
    'video_count' => 3,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'EP8eeyxy8lc',
        'title' => 'How many questions to attend from each sections to get nit\'s ??',
        'duration' => '7:22',
        'published' => '2021-03-02',
        'thumbnail' => 'https://i.ytimg.com/vi/EP8eeyxy8lc/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'pv0MFFHuvSg',
        'title' => 'Mark required out of 1000 to get into NIT\'s??',
        'duration' => '4:39',
        'published' => '2021-03-02',
        'thumbnail' => 'https://i.ytimg.com/vi/pv0MFFHuvSg/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'fyjAmrZcoak',
        'title' => '#Nimcet Marking scheme',
        'duration' => '2:36',
        'published' => '2021-02-20',
        'thumbnail' => 'https://i.ytimg.com/vi/fyjAmrZcoak/mqdefault.jpg',
      ),
    ),
  ),
  12 => 
  array (
    'id' => 'PLPjOHg-oHsUe5orGFt1kDOsLIBvZ8Wev2',
    'title' => 'NIMCET SYLLABUS',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Detailed breakdown of the official NIMCET MCA entrance syllabus across Mathematics, Reasoning, Computer, and English.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUe5orGFt1kDOsLIBvZ8Wev2',
    'thumbnail' => 'https://i.ytimg.com/vi/va5PnvkFh60/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'va5PnvkFh60',
        'title' => '#NIMCET MCA SYLLABUS',
        'duration' => '7:49',
        'published' => '2021-02-20',
        'thumbnail' => 'https://i.ytimg.com/vi/va5PnvkFh60/mqdefault.jpg',
      ),
    ),
  ),
  13 => 
  array (
    'id' => 'PLPjOHg-oHsUcetLDzj9XYSNw8d8hT7e4m',
    'title' => 'MCA COLLEGES',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Eligibility criteria, fees, exam dates, and rank cutoffs for top MCA colleges: NITs, JNU, BHU, DU, HCU, BIT, VIT, IPU, and Odisha Govt colleges.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcetLDzj9XYSNw8d8hT7e4m',
    'thumbnail' => 'https://i.ytimg.com/vi/FIg1waLWHSI/hqdefault.jpg',
    'video_count' => 13,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'FIg1waLWHSI',
        'title' => 'JNU MCA 2021 | Eligibility??',
        'duration' => '3:08',
        'published' => '2021-08-31',
        'thumbnail' => 'https://i.ytimg.com/vi/FIg1waLWHSI/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'GgyTVk_p_nk',
        'title' => 'BHU MCA 2021 || Eligibility || Last date to apply?? || Examination fees??',
        'duration' => '2:09',
        'published' => '2021-08-31',
        'thumbnail' => 'https://i.ytimg.com/vi/GgyTVk_p_nk/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'enJ7smwHirI',
        'title' => 'DU MCA 2021 || Eligibility || Last date to apply? | Test Centres? | Registration fees?',
        'duration' => '4:20',
        'published' => '2021-07-31',
        'thumbnail' => 'https://i.ytimg.com/vi/enJ7smwHirI/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => 'Rn_Ut1Sp2S0',
        'title' => 'MAH CET MCA 2021|| Eligibility??|| Last date to apply??',
        'duration' => '3:46',
        'published' => '2021-07-05',
        'thumbnail' => 'https://i.ytimg.com/vi/Rn_Ut1Sp2S0/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => '_Ek8IShsIa4',
        'title' => 'HCU MCA 2021 | Eligibility | Application fees | Last date to apply??',
        'duration' => '5:04',
        'published' => '2021-06-23',
        'thumbnail' => 'https://i.ytimg.com/vi/_Ek8IShsIa4/mqdefault.jpg',
      ),
      5 => 
      array (
        'videoId' => 'Rnfs7ppaDlA',
        'title' => 'IPU MCA 2021 | Eligibility | Last date to apply | Application Fees??',
        'duration' => '8:08',
        'published' => '2021-06-19',
        'thumbnail' => 'https://i.ytimg.com/vi/Rnfs7ppaDlA/mqdefault.jpg',
      ),
      6 => 
      array (
        'videoId' => 'pHSJaWC66Bo',
        'title' => 'How to apply for JAMIA MCA ? Application process?',
        'duration' => '11:36',
        'published' => '2021-05-24',
        'thumbnail' => 'https://i.ytimg.com/vi/pHSJaWC66Bo/mqdefault.jpg',
      ),
      7 => 
      array (
        'videoId' => 'Zidme9U1he4',
        'title' => 'JAMIA MCA 2021 | Last date to apply ? | Eligibility?',
        'duration' => '8:13',
        'published' => '2021-05-23',
        'thumbnail' => 'https://i.ytimg.com/vi/Zidme9U1he4/mqdefault.jpg',
      ),
      8 => 
      array (
        'videoId' => 'vZS6hlTOFLs',
        'title' => 'BIT MCA 2021 | Eligibility |Fee Structure | Last date to apply?',
        'duration' => '16:36',
        'published' => '2021-05-02',
        'thumbnail' => 'https://i.ytimg.com/vi/vZS6hlTOFLs/mqdefault.jpg',
      ),
      9 => 
      array (
        'videoId' => 'ixFNpM9iZOM',
        'title' => 'Hyderabad University eligibility criteria for Nimcet 2021 || MCA || #education4all',
        'duration' => '4:46',
        'published' => '2021-03-13',
        'thumbnail' => 'https://i.ytimg.com/vi/ixFNpM9iZOM/mqdefault.jpg',
      ),
      10 => 
      array (
        'videoId' => 'tje7yRMG1Y8',
        'title' => 'VIT MCA Complete Information for 2021',
        'duration' => '19:10',
        'published' => '2021-03-11',
        'thumbnail' => 'https://i.ytimg.com/vi/tje7yRMG1Y8/mqdefault.jpg',
      ),
      11 => 
      array (
        'videoId' => 'Z6ug9y8yB14',
        'title' => 'NIMCET Colleges with RANK???',
        'duration' => '6:41',
        'published' => '2021-03-11',
        'thumbnail' => 'https://i.ytimg.com/vi/Z6ug9y8yB14/mqdefault.jpg',
      ),
      12 => 
      array (
        'videoId' => 'Rhbp8W1cf0Q',
        'title' => 'Top 3 Government Technical MCA Colleges in Odisha',
        'duration' => '9:39',
        'published' => '2021-05-10',
        'thumbnail' => 'https://i.ytimg.com/vi/Rhbp8W1cf0Q/mqdefault.jpg',
      ),
    ),
  ),
  14 => 
  array (
    'id' => 'PLPjOHg-oHsUd_GGYf3Q28TJUYp3VtRZId',
    'title' => 'OJEE MCA COUNSELLING PROCESS',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Complete guidance on OJEE MCA counselling schedules, choice filling, college selection, and Special OJEE admit card updates.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUd_GGYf3Q28TJUYp3VtRZId',
    'thumbnail' => 'https://i.ytimg.com/vi/OcftazaWbwE/hqdefault.jpg',
    'video_count' => 3,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'OcftazaWbwE',
        'title' => 'OJEE MCA Counselling Schedule and other important Topics discussed...All doubts going to be cleared',
        'duration' => '4:01',
        'published' => '2023-07-30',
        'thumbnail' => 'https://i.ytimg.com/vi/OcftazaWbwE/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'G6YGG8Frsgo',
        'title' => 'Special OJEE Admit Card are Out !!! HURRY UP and all the best for your Exam',
        'duration' => '1:13',
        'published' => '2023-07-29',
        'thumbnail' => 'https://i.ytimg.com/vi/G6YGG8Frsgo/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'T5cw_I3jnFk',
        'title' => 'OJEE MCA Counselling Process for College Selection',
        'duration' => '4:07',
        'published' => '2023-07-22',
        'thumbnail' => 'https://i.ytimg.com/vi/T5cw_I3jnFk/mqdefault.jpg',
      ),
    ),
  ),
  15 => 
  array (
    'id' => 'PLPjOHg-oHsUeO9QqSzVDUCfX2Vyi5rPHJ',
    'title' => 'MCA EDUCATION LOAN PROCESS',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Step-by-step guidance on securing an MCA education loan and preparing gap certificates for college admissions.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUeO9QqSzVDUCfX2Vyi5rPHJ',
    'thumbnail' => 'https://i.ytimg.com/vi/BO5VWGnMduI/hqdefault.jpg',
    'video_count' => 2,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'BO5VWGnMduI',
        'title' => 'MCA Education Loan Process',
        'duration' => '10:49',
        'published' => '2023-08-17',
        'thumbnail' => 'https://i.ytimg.com/vi/BO5VWGnMduI/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => '6yAWLqle8HA',
        'title' => 'All about the Gap Certificate',
        'duration' => '3:00',
        'published' => '2023-09-05',
        'thumbnail' => 'https://i.ytimg.com/vi/6yAWLqle8HA/mqdefault.jpg',
      ),
    ),
  ),
  16 => 
  array (
    'id' => 'PLPjOHg-oHsUc6ixdeb9VZ2nw691Q17bcl',
    'title' => 'OJEE MCA 2023',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Understanding OJEE Tuition Fee Waiver (TFW) eligibility and application guidelines for MCA students.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUc6ixdeb9VZ2nw691Q17bcl',
    'thumbnail' => 'https://i.ytimg.com/vi/y-y6LNqCq7Y/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'y-y6LNqCq7Y',
        'title' => 'What is OJEE TFW and who are eligible for TFW?',
        'duration' => '3:53',
        'published' => '2023-07-26',
        'thumbnail' => 'https://i.ytimg.com/vi/y-y6LNqCq7Y/mqdefault.jpg',
      ),
    ),
  ),
  17 => 
  array (
    'id' => 'PLPjOHg-oHsUd5nweVdu4grrjka1ZIcLBy',
    'title' => 'NIMCET - 2023',
    'category' => 'NIMCET & MCA',
    'featured' => false,
    'description' => 'Important NIMCET registration deadlines, exam alerts, and counselling announcements.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUd5nweVdu4grrjka1ZIcLBy',
    'thumbnail' => 'https://i.ytimg.com/vi/bOT9IHq_MCQ/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'bOT9IHq_MCQ',
        'title' => 'Today is the last day to apply for NIMCET 2023...HURRY UP!!!',
        'duration' => '1:43',
        'published' => '2023-04-16',
        'thumbnail' => 'https://i.ytimg.com/vi/bOT9IHq_MCQ/mqdefault.jpg',
      ),
    ),
  ),
  18 => 
  array (
    'id' => 'PLPjOHg-oHsUcqF9ADS5xDKgICyoaoH8L5',
    'title' => 'SILICON DIARY',
    'category' => 'Campus & Vlogs',
    'featured' => false,
    'description' => 'Campus life, MCA labs, hostel tour, and memorable moments at Silicon Institute of Technology, Bhubaneswar.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcqF9ADS5xDKgICyoaoH8L5',
    'thumbnail' => 'https://i.ytimg.com/vi/BRNsTnCaPPg/hqdefault.jpg',
    'video_count' => 5,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'BRNsTnCaPPg',
        'title' => 'First Day is always memorable...It\'s been almost 2 years at Silicon Institute Of Technology, BBSR',
        'duration' => '7:43',
        'published' => '2023-04-21',
        'thumbnail' => 'https://i.ytimg.com/vi/BRNsTnCaPPg/mqdefault.jpg',
      ),
      1 => 
      array (
        'videoId' => 'Zrf_JMfrEAw',
        'title' => 'Last day of our college Seminar and project Presentation of MCA 2K23 Batch in SIT,BBSR.',
        'duration' => '11:31',
        'published' => '2023-07-28',
        'thumbnail' => 'https://i.ytimg.com/vi/Zrf_JMfrEAw/mqdefault.jpg',
      ),
      2 => 
      array (
        'videoId' => 'Hb7k5jR6I58',
        'title' => 'Hostel Tour Of SIT Bhubaneswar #silicontech #sit_bbsr #infocity',
        'duration' => '5:33',
        'published' => '2022-08-14',
        'thumbnail' => 'https://i.ytimg.com/vi/Hb7k5jR6I58/mqdefault.jpg',
      ),
      3 => 
      array (
        'videoId' => '9w0uIKNA8sU',
        'title' => 'MCA Lab System No. 17...Great memories left behind !!!',
        'duration' => '0:16',
        'published' => '2023-08-01',
        'thumbnail' => 'https://i.ytimg.com/vi/9w0uIKNA8sU/mqdefault.jpg',
      ),
      4 => 
      array (
        'videoId' => 'zxs3UPB2hWM',
        'title' => 'MCA LAB at Silicon Institute of Technology ,Bhubaneswar',
        'duration' => '4:06',
        'published' => '2023-08-02',
        'thumbnail' => 'https://i.ytimg.com/vi/zxs3UPB2hWM/mqdefault.jpg',
      ),
    ),
  ),
  19 => 
  array (
    'id' => 'PLPjOHg-oHsUcccGZdrkxhYaLBv7m_jaA2',
    'title' => 'Vlogs',
    'category' => 'Campus & Vlogs',
    'featured' => false,
    'description' => 'Tech hub explorations and developer vlogs, including Infocity Bhubaneswar.',
    'url' => 'https://www.youtube.com/playlist?list=PLPjOHg-oHsUcccGZdrkxhYaLBv7m_jaA2',
    'thumbnail' => 'https://i.ytimg.com/vi/Dk5qdwi6tYA/hqdefault.jpg',
    'video_count' => 1,
    'videos' => 
    array (
      0 => 
      array (
        'videoId' => 'Dk5qdwi6tYA',
        'title' => 'Infocity Bhubaneswar : A Journey of Discovery @engineermukeshsahu',
        'duration' => '11:09',
        'published' => '2026-04-25',
        'thumbnail' => 'https://i.ytimg.com/vi/Dk5qdwi6tYA/mqdefault.jpg',
      ),
    ),
  ),
);
}

/**
 * Fetch approved YouTube playlists & approved videos from the database.
 * ONLY videos with approval_status = 'approved' are returned for frontend display.
 */
function get_approved_youtube_playlists_from_db(): array
{
    $db = get_db();

    $plRows = $db->query("
        SELECT playlist_id, title, category, description, thumbnail, is_featured, approval_status, order_index
        FROM youtube_playlists
        ORDER BY order_index ASC, id ASC
    ")->fetchAll();

    if (empty($plRows)) {
        return [];
    }

    $vidStmt = $db->query("
        SELECT playlist_id, video_id, title, duration, published_date, thumbnail
        FROM youtube_videos
        WHERE approval_status = 'approved'
        ORDER BY order_index ASC, id ASC
    ");
    $videosByPlaylist = [];
    foreach ($vidStmt->fetchAll() as $vr) {
        $pid = $vr['playlist_id'];
        $videosByPlaylist[$pid][] = [
            'videoId'   => $vr['video_id'],
            'title'     => $vr['title'],
            'duration'  => $vr['duration'] ?: 'Watch',
            'published' => $vr['published_date'] ?? '',
            'thumbnail' => $vr['thumbnail'] ?: "https://i.ytimg.com/vi/{$vr['video_id']}/mqdefault.jpg",
        ];
    }

    $result = [];
    foreach ($plRows as $row) {
        $pid = $row['playlist_id'];
        $approvedVideos = $videosByPlaylist[$pid] ?? [];
        if (empty($approvedVideos)) {
            continue; // Hide playlists that have zero admin-approved videos
        }
        $firstVidId = $approvedVideos[0]['videoId'];
        $result[] = [
            'id'              => $pid,
            'title'           => $row['title'],
            'category'        => $row['category'],
            'featured'        => (bool)$row['is_featured'],
            'approval_status' => $row['approval_status'] ?? 'pending',
            'description'     => (string)($row['description'] ?? ''),
            'url'             => "https://www.youtube.com/playlist?list={$pid}",
            'thumbnail'       => "https://i.ytimg.com/vi/{$firstVidId}/hqdefault.jpg",
            'video_count'     => count($approvedVideos),
            'videos'          => $approvedVideos,
        ];
    }

    return $result;
}

/**
 * Fetch filtered admin-approved playlists by category and/or search keyword
 */
function get_youtube_playlists(?string $category = null, ?string $search = null): array
{
    $all = get_approved_youtube_playlists_from_db();
    $category = trim((string)$category);
    $search = strtolower(trim((string)$search));

    return array_values(array_filter($all, function ($pl) use ($category, $search) {
        if ($category !== '' && $pl['category'] !== $category) {
            return false;
        }
        if ($search !== '') {
            $haystack = strtolower($pl['title'] . ' ' . $pl['category'] . ' ' . $pl['description']);
            foreach ($pl['videos'] as $v) {
                $haystack .= ' ' . strtolower($v['title']);
            }
            if (strpos($haystack, $search) === false) {
                return false;
            }
        }
        return true;
    }));
}

/**
 * Fetch admin-approved playlists for the homepage showcase.
 * Requires both playlist-level approval_status = 'approved' and >= 1 approved video.
 */
function get_featured_youtube_playlists(int $limit = 8): array
{
    $all = get_approved_youtube_playlists_from_db();
    $approvedPlaylists = array_values(array_filter($all, function ($pl) {
        return ($pl['approval_status'] ?? 'pending') === 'approved';
    }));
    usort($approvedPlaylists, function ($a, $b) {
        return ($b['featured'] ? 1 : 0) <=> ($a['featured'] ? 1 : 0);
    });
    return array_slice($approvedPlaylists, 0, $limit);
}

/**
 * Find single admin-approved playlist by YouTube playlist ID
 */
function get_youtube_playlist_by_id(string $playlistId): ?array
{
    foreach (get_approved_youtube_playlists_from_db() as $pl) {
        if ($pl['id'] === $playlistId) {
            return $pl;
        }
    }
    return null;
}
