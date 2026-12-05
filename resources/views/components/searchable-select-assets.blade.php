<style>
  .choices {
    width: 100%;
    margin-bottom: 0;
    font-size: 14px;
  }
  .choices[data-type*="select-one"] .choices__inner {
    min-height: 42px;
    display: flex;
    align-items: center;
    width: 100%;
    padding: 6px 36px 6px 12px;
    border: 1px solid #D1D5DB;
    border-radius: 8px;
    background-color: #FFFFFF;
    font-size: 14px;
    line-height: 1.5;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .choices[data-type*="select-one"].is-focused .choices__inner,
  .choices[data-type*="select-one"].is-open .choices__inner {
    border-color: rgb(var(--colors-primary-500));
    box-shadow: 0 0 0 3px rgba(var(--colors-primary-500), 0.15);
  }
  .choices[data-type*="select-one"]::after {
    content: "";
    position: absolute;
    right: 12px;
    top: 50%;
    width: 16px;
    height: 16px;
    margin-top: -8px;
    border: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 16px 16px;
    pointer-events: none;
    transition: transform 0.2s ease;
  }
  .choices[data-type*="select-one"].is-open::after {
    margin-top: -8px;
    border: 0;
    transform: rotate(180deg);
  }
  .choices[data-type*="select-one"] .choices__list--single {
    padding: 0;
    width: 100%;
  }
  .choices[data-type*="select-one"] .choices__list--single .choices__item {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .choices__placeholder {
    color: #9CA3AF;
    opacity: 1;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown,
  .choices[data-type*="select-one"] .choices__list[aria-expanded],
  .choices__list--dropdown.choices-portal-open {
    margin-top: 6px;
    width: 100%;
    background-color: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 4px 10px -4px rgba(15, 23, 42, 0.08);
    z-index: 1065;
    overflow: hidden;
  }
  .choices__list--dropdown.choices-portal-open {
    margin-top: 0;
    visibility: visible;
  }
  .choices__list--dropdown.choices-portal-open .choices__input--cloned {
    display: block;
    width: calc(100% - 20px);
    margin: 10px;
    height: 38px;
    padding: 8px 12px 8px 36px;
    font-size: 13px;
    line-height: 1.4;
    color: #111827;
    opacity: 1;
    border: 1px solid #D1D5DB;
    border-radius: 8px;
    background-color: #F9FAFB !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'%3E%3C/line%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 11px center;
    background-size: 16px 16px;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
  }
  .choices__list--dropdown.choices-portal-open .choices__input--cloned:focus {
    border-color: rgb(var(--colors-primary-500));
    box-shadow: 0 0 0 3px rgba(var(--colors-primary-500), 0.12);
    background-color: #FFFFFF !important;
    outline: none;
  }
  .choices__list--dropdown.choices-portal-open .choices__list {
    max-height: 240px;
    overflow-y: auto;
    padding: 6px;
  }
  .choices__list--dropdown.choices-portal-open .choices__item--selectable {
    position: relative;
    padding: 10px 36px 10px 12px;
    font-size: 14px;
    line-height: 1.4;
    color: #1F2937;
    border-radius: 6px;
    margin-bottom: 2px;
    cursor: pointer;
    transition: background-color 0.12s ease, color 0.12s ease;
  }
  .choices__list--dropdown.choices-portal-open .choices__item--selectable::after {
    display: none;
  }
  .choices__list--dropdown.choices-portal-open .choices__item--selectable.is-highlighted {
    background-color: #F3F4F6;
    color: #111827;
  }
  .choices__list--dropdown.choices-portal-open .choices__item--selectable.is-selected {
    background-color: rgba(var(--colors-primary-500), 0.1);
    color: rgb(var(--colors-primary-500));
    font-weight: 500;
  }
  .choices__list--dropdown.choices-portal-open .choices__item--selectable.is-selected::before {
    content: "";
    position: absolute;
    right: 12px;
    top: 50%;
    width: 16px;
    height: 16px;
    margin-top: -8px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234680FF' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 16px 16px;
  }
  .choices__list--dropdown.choices-portal-open .choices__item[data-value=""] {
    display: none;
  }
  .choices__list--dropdown.choices-portal-open .has-no-results {
    padding: 14px 12px;
    text-align: center;
    color: #6B7280;
    font-size: 13px;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__input--cloned {
    display: block;
    width: calc(100% - 20px);
    margin: 10px;
    height: 38px;
    padding: 8px 12px 8px 36px;
    font-size: 13px;
    line-height: 1.4;
    color: #111827;
    opacity: 1;
    border: 1px solid #D1D5DB;
    border-radius: 8px;
    background-color: #F9FAFB !important;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%239CA3AF' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'%3E%3C/circle%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'%3E%3C/line%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: 11px center;
    background-size: 16px 16px;
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__input--cloned:focus {
    border-color: rgb(var(--colors-primary-500));
    box-shadow: 0 0 0 3px rgba(var(--colors-primary-500), 0.12);
    background-color: #FFFFFF !important;
    outline: none;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__list {
    max-height: 240px;
    overflow-y: auto;
    padding: 4px 6px 6px;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item--selectable {
    position: relative;
    padding: 10px 36px 10px 12px;
    font-size: 14px;
    line-height: 1.4;
    color: #1F2937;
    border-radius: 6px;
    margin-bottom: 2px;
    cursor: pointer;
    transition: background-color 0.12s ease, color 0.12s ease;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item--selectable::after {
    display: none;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item--selectable.is-highlighted {
    background-color: #F3F4F6;
    color: #111827;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item--selectable.is-selected {
    background-color: rgba(var(--colors-primary-500), 0.1);
    color: rgb(var(--colors-primary-500));
    font-weight: 500;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item--selectable.is-selected::before {
    content: "";
    position: absolute;
    right: 12px;
    top: 50%;
    width: 16px;
    height: 16px;
    margin-top: -8px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234680FF' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 16px 16px;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .choices__item[data-value=""] {
    display: none;
  }
  .choices[data-type*="select-one"] .choices__list--dropdown .has-no-results {
    padding: 14px 12px;
    text-align: center;
    color: #6B7280;
    font-size: 13px;
  }
  .choices.choices--sm[data-type*="select-one"] .choices__inner {
    min-height: 34px;
    padding: 3px 30px 3px 10px;
    font-size: 13px;
  }
  .choices.choices--sm[data-type*="select-one"]::after {
    right: 9px;
  }
  .table-responsive .choices[data-type*="select-one"] .choices__list--dropdown {
    min-width: 180px;
  }
</style>
