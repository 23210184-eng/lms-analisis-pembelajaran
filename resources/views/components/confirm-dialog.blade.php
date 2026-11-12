@props([
    'action' => null,
    'href' => null,
    'formId' => null,
    'title',
    'description',
    'confirmLabel' => null,
])

@php
    $titleId = 'confirm-dialog-title-'.\Illuminate\Support\Str::uuid();
    $descriptionId = 'confirm-dialog-description-'.\Illuminate\Support\Str::uuid();
@endphp

<div
    x-data="{
        open: false,
        trigger: null,
        destination: @js($href),
        formId: @js($formId),
        openDialog(event) {
            this.trigger = event.submitter ?? document.activeElement;
            this.open = true;
            this.$nextTick(() => this.$refs.dialog.focus());
        },
        closeDialog() {
            this.open = false;
            this.$nextTick(() => {
                if (this.trigger) {
                    this.trigger.focus();
                }
            });
        },
        confirmAction() {
            if (this.destination) {
                window.location.assign(this.destination);
                return;
            }

            if (this.formId) {
                document.getElementById(this.formId)?.submit();
                return;
            }

            this.$refs.form.submit();
        },
    }"
    x-on:keydown.escape.window="if (open) closeDialog()"
>
    @if ($href)
        <a
            href="{{ $href }}"
            class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-4 py-2.5 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
            x-on:click.prevent="openDialog($event)"
        >
            {{ $slot }}
        </a>
    @elseif ($action)
        <form
            x-ref="form"
            method="POST"
            action="{{ $action }}"
            class="inline-flex"
            x-on:submit.prevent="openDialog($event)"
        >
            @csrf
            @method('DELETE')
        {{ $slot }}
        </form>
    @elseif ($formId)
        {{ $slot }}
    @endif

    <div
        x-cloak
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-[70] flex items-center justify-center p-4"
        role="presentation"
    >
        <div
            class="absolute inset-0 bg-[#14231F]/50"
            x-on:click="closeDialog()"
            aria-hidden="true"
        ></div>

        <div
            x-ref="dialog"
            tabindex="-1"
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $titleId }}"
            aria-describedby="{{ $descriptionId }}"
            x-on:click.stop
            class="relative w-full max-w-[440px] rounded-card border border-lms-border bg-white p-6 shadow-xl focus:outline-none"
        >
            <h2 id="{{ $titleId }}" class="text-lg font-extrabold text-lms-text">
                {{ $title }}
            </h2>

            <div id="{{ $descriptionId }}" class="mt-2 space-y-2 text-sm text-lms-muted">
                <p>{{ $description }}</p>
                    @if ($action || $formId)
                    <p>Tindakan ini permanen dan tidak dapat dibatalkan.</p>
                    <p>Data yang sudah memiliki riwayat pengerjaan tidak dapat dihapus.</p>
                @endif
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    x-on:click="closeDialog()"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-control border border-lms-border bg-white px-4 py-2.5 text-sm font-semibold text-lms-text transition-colors hover:bg-lms-bg focus:outline-none focus:ring-2 focus:ring-lms-accent focus:ring-offset-2"
                >
                    Batal
                </button>

                <button
                    type="button"
                    x-on:click="confirmAction()"
                    @class([
                        'inline-flex min-h-[44px] items-center justify-center rounded-control px-4 py-2.5 text-sm font-semibold text-white transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2',
                        'bg-[#7A1F10] hover:bg-[#64180C] focus:ring-[#7A1F10]' => $action || $formId,
                        'bg-lms-accent hover:bg-lms-accent-hover focus:ring-lms-accent' => $href,
                    ])
                >
                    {{ $confirmLabel ?? ($href ? 'Ya, keluar' : 'Ya, hapus') }}
                </button>
            </div>
        </div>
    </div>
</div>
