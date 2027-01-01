<div>
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-16">
        <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-lg sm:p-10">
            <div class="flex flex-wrap items-start justify-between gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-brandGreen">School portal</p>
                    <h1 class="mt-2 font-display text-3xl font-extrabold text-brandDark sm:text-4xl">Welcome, {{ $school->name }}</h1>
                    <p class="mt-3 text-sm text-gray-600">You are signed in as {{ $school->email }}.</p>
                </div>
                <form wire:submit="logout">
                    <button type="submit" wire:loading.attr="disabled"
                        class="rounded-full border border-gray-200 px-5 py-2.5 text-sm font-semibold text-brandDark transition hover:bg-gray-50 disabled:cursor-wait disabled:opacity-70">
                        Sign out
                    </button>
                </form>
            </div>
            <section class="mt-10 border-t border-gray-100 pt-8" aria-labelledby="student-form-title">
                <h2 id="student-form-title" class="font-display text-2xl font-bold text-brandDark">Add student</h2>
                <p class="mt-2 text-sm text-gray-600">Student records are saved under your school account.</p>
                @if ($notice)
                    <p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800" role="status">{{ $notice }}</p>
                @endif

                <form wire:submit="addStudent" class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="student-name" class="mb-1 block text-sm font-semibold text-gray-700">Student name</label>
                        <input id="student-name" type="text" wire:model="name" required maxlength="255"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                        @error('name') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="student-father-name" class="mb-1 block text-sm font-semibold text-gray-700">Father name</label>
                        <input id="student-father-name" type="text" wire:model="fatherName" required maxlength="255"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                        @error('fatherName') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="student-date-of-birth" class="mb-1 block text-sm font-semibold text-gray-700">Date of birth</label>
                        <input id="student-date-of-birth" type="date" wire:model="dateOfBirth" required max="{{ now()->toDateString() }}"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                        @error('dateOfBirth') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="student-mobile-number" class="mb-1 block text-sm font-semibold text-gray-700">Mobile number</label>
                        <input id="student-mobile-number" type="tel" wire:model="mobileNumber" required maxlength="40" autocomplete="tel"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20">
                        @error('mobileNumber') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="student-address" class="mb-1 block text-sm font-semibold text-gray-700">Address</label>
                        <textarea id="student-address" wire:model="address" required maxlength="2000" rows="3"
                            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-brandGreen focus:outline-none focus:ring-2 focus:ring-brandGreen/20"></textarea>
                        @error('address') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="student-photo" class="mb-1 block text-sm font-semibold text-gray-700">Student photo</label>
                        <input id="student-photo" type="file" wire:model="studentPhoto" accept="image/*" capture="environment" required
                            class="block w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-700 file:mr-4 file:rounded-full file:border-0 file:bg-brandSurface file:px-4 file:py-2 file:font-semibold file:text-brandGreen">
                        <p class="mt-1 text-xs text-gray-500">On supported mobile browsers, this opens the rear camera. JPG, PNG, or WebP; maximum 5 MB.</p>
                        @error('studentPhoto') <p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" wire:loading.attr="disabled" wire:target="addStudent, studentPhoto"
                            class="inline-flex items-center justify-center rounded-full bg-brandGreen px-6 py-3 font-bold text-white transition hover:brightness-110 disabled:cursor-wait disabled:opacity-70">
                            <span wire:loading.remove wire:target="addStudent">Save student</span>
                            <span wire:loading wire:target="addStudent" role="status">Saving student...</span>
                        </button>
                    </div>
                </form>
            </section>

            <section class="mt-10 border-t border-gray-100 pt-8" aria-labelledby="students-title">
                <h2 id="students-title" class="font-display text-2xl font-bold text-brandDark">Students</h2>
                <div class="mt-5 grid gap-4">
                    @forelse ($students as $student)
                        <article wire:key="student-{{ $student->id }}" class="rounded-2xl border border-gray-100 p-5">
                            <div class="flex flex-col gap-5 sm:flex-row">
                                <img src="{{ route('school.students.photo', $student) }}" alt="Student photo of {{ $student->name }}"
                                    loading="lazy" class="h-28 w-28 rounded-xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-semibold text-brandDark">{{ $student->name }}</h3>
                                    <p class="mt-1 text-sm text-gray-600">Father: {{ $student->father_name }}</p>
                                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                                        <div><dt class="font-semibold text-gray-700">Date of birth</dt><dd class="mt-1 text-gray-600">{{ $student->date_of_birth->format('M j, Y') }}</dd></div>
                                        <div><dt class="font-semibold text-gray-700">Mobile</dt><dd class="mt-1 text-gray-600">{{ $student->mobile_number }}</dd></div>
                                        <div class="sm:col-span-2"><dt class="font-semibold text-gray-700">Address</dt><dd class="mt-1 whitespace-pre-line text-gray-600">{{ $student->address }}</dd></div>
                                    </dl>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl bg-brandSurface p-5 text-sm text-gray-600">No students have been added yet.</p>
                    @endforelse
                </div>
                @if ($students->hasPages())
                    <div class="mt-6">{{ $students->links() }}</div>
                @endif
            </section>
        </div>
    </section>
</div>
