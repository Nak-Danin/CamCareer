<x-layouts.master-layout>
    <div class="bg-[#faf8ff] font-['Inter',sans-serif] antialiased">
        {{-- Page Header --}}
        <x-shared.page-header pageTitle="Terms of Service" description="Please read these terms carefully before using the CamCareer platform." />

        {{-- 2-Column Layout --}}
        <section class="max-w-300 mx-auto px-6 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- Sticky Table of Contents --}}
                <aside class="lg:col-span-4 lg:sticky lg:top-65">
                    <div class="bg-white border border-[#c3c6d6] rounded-xl p-6">
                        <h2 class="text-[14px] leading-5 font-semibold tracking-wider text-[#191b23] mb-4 pb-2 border-b border-[#c3c6d6]">Table of Contents</h2>
                        <nav aria-label="Table of Contents" class="flex flex-col gap-1" id="toc-nav">
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#0052CC] bg-[#f3f3fd] font-medium transition-colors" data-toc-link="section-1" href="#section-1">1. Acceptance of Terms</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-2" href="#section-2">2. User Accounts &amp; Eligibility</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-3" href="#section-3">3. Job Seekers &amp; Employers</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-4" href="#section-4">4. Content &amp; Intellectual Property</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-5" href="#section-5">5. Prohibited Conduct</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-6" href="#section-6">6. Limitation of Liability</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-7" href="#section-7">7. Governing Law in the Kingdom of Cambodia</a>
                            <a class="toc-link px-2 py-2 rounded-lg text-[14px] leading-5 text-[#434654] hover:text-[#0052CC] hover:bg-[#f3f3fd] transition-colors" data-toc-link="section-8" href="#section-8">8. Contact Information</a>
                        </nav>
                    </div>
                </aside>

                {{-- Main Content Card --}}
                <article class="lg:col-span-8 bg-white border border-[#c3c6d6] rounded-xl p-6 md:p-8 space-y-8">

                    <section class="scroll-mt-24" id="section-1">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">1. Acceptance of Terms</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            By accessing or using the CamboJobs website, mobile applications, or any related recruitment services (collectively, the "Platform"), you agree to be bound by these Terms of Service ("Terms"). If you do not agree to all of these Terms, you are not authorized to access or use the Platform.
                        </p>
                        <p class="text-[16px] leading-6 text-[#434654]">
                            We reserve the right to modify or update these Terms at any time. Any changes will be effective immediately upon posting on this page, with the "Last Updated" date revised accordingly. Your continued use of CamboJobs after any such changes constitutes your acceptance of the new Terms.
                        </p>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-2">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">2. User Accounts &amp; Eligibility</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            To access certain features of the Platform, such as applying for jobs or posting employment opportunities, you must register for an account. You represent and warrant that:
                        </p>
                        <ul class="list-disc pl-6 space-y-2 text-[16px] leading-6 text-[#434654]">
                            <li>You are at least 18 years of age or the legal working age in the Kingdom of Cambodia.</li>
                            <li>All registration information you submit is accurate, current, and complete.</li>
                            <li>You will maintain the security of your password and accept all risks of unauthorized access to your account.</li>
                            <li>You will promptly notify CamboJobs if you discover or suspect any security breaches related to the Platform.</li>
                        </ul>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-3">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">3. Job Seekers &amp; Employers</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            CamboJobs serves as an intermediary platform connecting job seekers with prospective employers. We do not act as an employment agency, nor do we guarantee employment or the suitability of any candidate.
                        </p>
                        <ul class="list-disc pl-6 space-y-2 text-[16px] leading-6 text-[#434654]">
                            <li><strong class="text-[#191b23] font-semibold">For Job Seekers:</strong> You are solely responsible for the accuracy of your resume, cover letters, and profile information. You acknowledge that employers may review and store your application materials.</li>
                            <li><strong class="text-[#191b23] font-semibold">For Employers:</strong> You agree to post only legitimate, accurate job openings that comply with Cambodian labor laws. Discriminatory, misleading, or fraudulent job postings are strictly prohibited and will result in immediate account termination.</li>
                        </ul>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-4">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">4. Content &amp; Intellectual Property</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            All content, trademarks, logos, software, and design elements on the Platform are the exclusive property of CamboJobs or its licensors and are protected under applicable intellectual property laws.
                        </p>
                        <p class="text-[16px] leading-6 text-[#434654]">
                            By submitting resumes, job descriptions, company profiles, or other materials to the Platform, you grant CamboJobs a non-exclusive, worldwide, royalty-free license to use, display, reproduce, and distribute such content solely for the purpose of operating and improving the Platform.
                        </p>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-5">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">5. Prohibited Conduct</h2>
                        <p class="text-[16px] text-[#434654] leading-relaxed mb-4">
                            When using CamboJobs, you agree not to engage in any of the following prohibited activities:
                        </p>
                        <ul class="list-disc pl-6 space-y-2 text-[16px] leading-6 text-[#434654]">
                            <li>Using automated scripts, bots, or scrapers to extract data, job listings, or user profiles from the Platform.</li>
                            <li>Posting false, defamatory, obscene, or unlawful content, including pyramid schemes or unsolicited commercial advertisements.</li>
                            <li>Charging job seekers any fee for job applications, interviews, or placement services.</li>
                            <li>Attempting to interfere with the proper working of the Platform, including introducing viruses or conducting denial-of-service attacks.</li>
                        </ul>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-6">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">6. Limitation of Liability</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            To the fullest extent permitted by applicable law, CamboJobs shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly, resulting from:
                        </p>
                        <ul class="list-disc pl-6 space-y-2 text-[16px] leading-6 text-[#434654]">
                            <li>Your access to, use of, or inability to use the Platform.</li>
                            <li>Any conduct or content of any third party, employer, or job seeker on the Platform.</li>
                            <li>Unauthorized access, use, or alteration of your transmissions or content.</li>
                        </ul>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-7">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">7. Governing Law in the Kingdom of Cambodia</h2>
                        <p class="text-[16px] leading-6 text-[#434654]">
                            These Terms and any disputes arising out of or related to them or the Platform shall be governed by and construed in accordance with the laws of the Kingdom of Cambodia, without regard to its conflict of law principles. Any legal action or proceeding arising under these Terms will be brought exclusively in the competent courts located in Phnom Penh, Kingdom of Cambodia.
                        </p>
                    </section>
                    <hr class="border-[#c3c6d6]" />

                    <section class="scroll-mt-24" id="section-8">
                        <h2 class="text-[20px] leading-7 font-semibold text-[#191b23] mb-4">8. Contact Information</h2>
                        <p class="text-[16px] leading-6 text-[#434654] mb-4">
                            If you have any questions, concerns, or legal inquiries regarding these Terms of Service, please contact our legal and compliance team:
                        </p>
                        <div class="bg-[#f3f3fd] border border-[#c3c6d6] rounded-xl p-4 space-y-1 text-[14px] leading-5 text-[#434654]">
                            <p><strong class="text-[#191b23] font-semibold">CamCareer Co., Ltd.</strong></p>
                            <p>7th Floor, Olympia City, Sensok District, Phnom Penh, Cambodia</p>
                            <p>Email: <a class="text-[#0052CC] hover:underline" href="mailto:nakdanin9@gmail.com">nakdanin9@gmail.com</a></p>
                            <p>Phone: ( +855 ) 81 505 193</p>
                        </div>
                    </section>

                    {{-- Contact Callout --}}
                    <div class="bg-[#f3f3fd] border border-[#c3c6d6] rounded-xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-[20px] leading-7 font-semibold text-[#191b23]">Questions about these terms?</h3>
                            <p class="text-[14px] leading-5 text-[#434654] mt-1">Our support team is available Monday through Friday, 8:00 AM – 5:00 PM ICT.</p>
                        </div>
                        <a class="inline-flex items-center justify-center text-[14px] leading-5 font-semibold tracking-wider bg-[#0052CC] text-white px-4 py-2 rounded-lg hover:bg-[#0747A6] transition-colors whitespace-nowrap" href="{{ route('contact') }}">Contact Support</a>
                    </div>
                </article>
            </div>
        </section>

        {{-- Active TOC highlighting --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sections = document.querySelectorAll('article section[id]');
                const tocLinks = document.querySelectorAll('.toc-link');

                const setActiveLink = (id) => {
                    tocLinks.forEach((link) => {
                        const active = link.dataset.tocLink === id;
                        link.classList.toggle('text-[#0052CC]', active);
                        link.classList.toggle('bg-[#f3f3fd]', active);
                        link.classList.toggle('font-medium', active);
                        link.classList.toggle('text-[#434654]', !active);
                    });
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) setActiveLink(entry.target.id);
                    });
                }, {
                    rootMargin: '-20% 0px -70% 0px'
                });

                sections.forEach((section) => observer.observe(section));
            });
        </script>
    </div>
</x-layouts.master-layout>